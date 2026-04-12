# Envío Masivo WhatsApp — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Agregar selección por checkboxes en la Base de Clientes y un modal de 2 pasos para enviar mensajes de WhatsApp masivos a los contactos seleccionados.

**Architecture:** Se extienden el componente Livewire `CustomerList` y su vista Blade. Para cada contacto seleccionado se busca o crea su `Conversation` (via `firstOrCreate`) y se usa la acción existente `SendWhatsAppMessage::execute()`. El modal tiene 2 pasos: redactar/editar mensaje (con 6 plantillas predefinidas) y confirmar destinatarios antes de enviar. No se necesitan migraciones ni modelos nuevos.

**Tech Stack:** Laravel, Livewire 3, Tailwind CSS, `App\Actions\SendWhatsAppMessage`, `App\Models\Conversation`.

**Spec:** `docs/superpowers/specs/2026-04-12-bulk-whatsapp-design.md`

---

## File Map

| Acción | Archivo | Responsabilidad |
|--------|---------|-----------------|
| MODIFICAR | `app/Livewire/Customers/CustomerList.php` | Nuevas propiedades de selección + estado del modal + 9 métodos bulk |
| MODIFICAR | `resources/views/livewire/customers/customer-list.blade.php` | Columna checkbox en tabla + barra flotante + modal 2 pasos |

---

## Task 1: Agregar propiedades y métodos de selección/bulk al componente

**Files:**
- Modify: `app/Livewire/Customers/CustomerList.php`

Este task agrega todo el PHP del feature. La vista (Task 2 y 3) lo usa pero no puede compilarse sin esto.

### Contexto crítico

- `Conversation` se crea con `firstOrCreate(['client_id' => ..., 'contact_id' => ...], ['status' => 'open', 'unread_count' => 0])`.
- `SendWhatsAppMessage::execute()` necesita la `Conversation` con las relaciones `client` y `contact` cargadas.
- Las plantillas están hardcodeadas en el componente — no en BD.
- `$selectedContacts` es un array de IDs enteros.
- `$bulkStep`: 1 = redactar, 2 = confirmar, 3 = resultado.

- [ ] **Step 1: Agregar imports y propiedades al componente**

Abrir `app/Livewire/Customers/CustomerList.php`. Agregar los imports que faltan después de los existentes:

```php
use App\Actions\SendWhatsAppMessage;
use App\Models\Conversation;
use Throwable;
```

Agregar las propiedades después del bloque `// ── Paginación`:

```php
// ── Selección de contactos ────────────────────────────────────────────────
public array $selectedContacts = [];
public bool  $selectAll        = false;

// ── Modal envío masivo ────────────────────────────────────────────────────
public bool   $showBulkModal    = false;
public int    $bulkStep         = 1;
public string $selectedTemplate = '';
public string $bulkMessage      = '';
public int    $sendingTotal     = 0;
public array  $sendErrors       = [];
```

- [ ] **Step 2: Agregar los métodos de selección**

Agregar después del método `resetFilters()`:

```php
// ── Métodos de selección ──────────────────────────────────────────────────

public function toggleContact(int $id): void
{
    if (in_array($id, $this->selectedContacts)) {
        $this->selectedContacts = array_values(array_filter(
            $this->selectedContacts, fn ($v) => $v !== $id
        ));
        $this->selectAll = false;
    } else {
        $this->selectedContacts[] = $id;
    }
}

public function updatedSelectAll(bool $value): void
{
    if ($value) {
        // Seleccionar todos los IDs de la página actual
        $this->selectedContacts = $this->getCustomersQuery()
            ->paginate($this->perPage)
            ->pluck('id')
            ->toArray();
    } else {
        $this->selectedContacts = [];
    }
}

public function clearSelection(): void
{
    $this->selectedContacts = [];
    $this->selectAll        = false;
}
```

- [ ] **Step 3: Agregar los métodos del modal**

Agregar después de `clearSelection()`:

```php
// ── Métodos del modal bulk ────────────────────────────────────────────────

public function openBulkModal(): void
{
    $this->bulkStep         = 1;
    $this->selectedTemplate = '';
    $this->bulkMessage      = '';
    $this->sendingTotal     = 0;
    $this->sendErrors       = [];
    $this->showBulkModal    = true;
}

public function selectTemplate(string $key): void
{
    $this->selectedTemplate = $key;
    $this->bulkMessage      = $this->getBulkTemplates()[$key]['body'] ?? '';
}

public function nextStep(): void
{
    $this->validate(['bulkMessage' => 'required|max:4096']);
    $this->bulkStep = 2;
}

public function prevStep(): void
{
    $this->bulkStep = 1;
}

public function closeBulkModal(): void
{
    $this->showBulkModal = false;
    $this->bulkStep      = 1;
    $this->bulkMessage   = '';
    $this->selectedTemplate = '';
    $this->sendErrors    = [];
}

public function closeBulkModalAndClear(): void
{
    $this->closeBulkModal();
    $this->clearSelection();
}

public function sendBulk(SendWhatsAppMessage $action): void
{
    $this->validate(['bulkMessage' => 'required|max:4096']);

    $contacts = Contact::with('client')
        ->whereIn('id', $this->selectedContacts)
        ->get();

    $this->sendingTotal = $contacts->count();
    $this->sendErrors   = [];

    foreach ($contacts as $contact) {
        try {
            $conversation = Conversation::firstOrCreate(
                ['client_id' => $contact->client_id, 'contact_id' => $contact->id],
                ['status' => 'open', 'unread_count' => 0]
            );
            // Cargar relaciones que necesita SendWhatsAppMessage
            $conversation->load(['client', 'contact']);

            $action->execute($conversation, $this->bulkMessage);
        } catch (Throwable $e) {
            $this->sendErrors[] = $contact->name ?? $contact->phone;
        }
    }

    $this->bulkStep = 3;
}

// ── Plantillas predefinidas ───────────────────────────────────────────────

public function getBulkTemplates(): array
{
    return [
        'sin_verte' => [
            'emoji'  => '👋',
            'title'  => 'Tanto tiempo sin verte',
            'desc'   => 'Reactivar clientes inactivos',
            'body'   => '¡Hola! 👋 Hace tiempo que no te vemos por aquí y nos gustaría saber cómo estás. Te esperamos con los mejores servicios. ¡Reservá tu turno y te esperamos con gusto! 😊',
        ],
        'oferta' => [
            'emoji'  => '🎉',
            'title'  => 'Oferta especial',
            'desc'   => 'Descuentos y promociones',
            'body'   => '¡Hola! 🎉 Tenemos una oferta especial para ti. Esta semana contamos con descuentos exclusivos en nuestros servicios. ¡No te lo pierdas y reservá tu turno ahora! ✨',
        ],
        'novedad' => [
            'emoji'  => '📢',
            'title'  => 'Novedad / Nuevo servicio',
            'desc'   => 'Anunciar algo nuevo',
            'body'   => '¡Hola! 📢 Tenemos novedades para ti. Incorporamos nuevos servicios que creemos que te van a encantar. ¡Pasate a conocerlos y reservá tu cita! 🙌',
        ],
        'visitanos' => [
            'emoji'  => '🏠',
            'title'  => 'Visítanos',
            'desc'   => 'Invitar a reservar',
            'body'   => '¡Hola! 🏠 Te invitamos a visitarnos. Nuestro equipo está listo para atenderte con todo el cariño de siempre. ¡Reservá tu turno y te esperamos! 💫',
        ],
        'felicitacion' => [
            'emoji'  => '🎂',
            'title'  => 'Felicitación',
            'desc'   => 'Cumpleaños u ocasión especial',
            'body'   => '¡Hola! 🎂 Queremos felicitarte en este día especial. Gracias por confiar en nosotros. ¡Tenemos algo especial esperándote, pasate a visitarnos! 🥳',
        ],
        'personalizado' => [
            'emoji'  => '✍️',
            'title'  => 'Mensaje personalizado',
            'desc'   => 'Escribir desde cero',
            'body'   => '',
        ],
    ];
}
```

- [ ] **Step 4: Verificar sintaxis**

```bash
php -l app/Livewire/Customers/CustomerList.php
```

Resultado esperado: `No syntax errors detected`

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/Customers/CustomerList.php
git commit -m "feat: add bulk selection and WhatsApp send methods to CustomerList"
```

---

## Task 2: Agregar checkboxes en la tabla y barra flotante

**Files:**
- Modify: `resources/views/livewire/customers/customer-list.blade.php`

Este task agrega la columna de checkbox en la tabla y la barra flotante. El modal se agrega en Task 3.

### Contexto

- `$selectedContacts` es una propiedad pública del componente Livewire — accesible directamente en la vista.
- `wire:model="selectAll"` sincroniza el checkbox del header con `$selectAll` y dispara `updatedSelectAll()`.
- `wire:click="toggleContact({{ $contact->id }})"` agrega/quita el contacto del array.
- La barra flotante usa `position: fixed` — va fuera del contenedor principal, al final del div raíz.

- [ ] **Step 1: Agregar columna checkbox en el `<thead>`**

En la vista, encontrar el `<thead>` de la tabla. La primera `<th>` actualmente es "Cliente". Agregar una nueva `<th>` de checkbox ANTES de ella:

```blade
<thead>
    <tr class="bg-gray-50 border-b border-gray-100">
        {{-- Checkbox "seleccionar todos" --}}
        <th class="px-4 py-3 w-10">
            <input type="checkbox"
                   wire:model.live="selectAll"
                   class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
        </th>
        {{-- Nombre --}}
        <th class="px-4 py-3 text-left">
        ... (resto igual)
```

- [ ] **Step 2: Agregar checkbox en cada `<tr>` del body**

Dentro del `@forelse($customers as $contact)`, agregar el `<td>` de checkbox como PRIMERA celda de cada fila, antes del `<td>` de "Cliente":

```blade
<tr class="hover:bg-gray-50/70 transition-colors {{ in_array($contact->id, $selectedContacts) ? 'bg-indigo-50/60' : '' }}">
    {{-- Checkbox de fila --}}
    <td class="px-4 py-3">
        <input type="checkbox"
               wire:click="toggleContact({{ $contact->id }})"
               @checked(in_array($contact->id, $selectedContacts))
               class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
    </td>
    {{-- Cliente --}}
    <td class="px-4 py-3">
    ... (resto igual)
```

**Importante:** también actualizar `colspan="10"` en el `@empty` a `colspan="11"` porque ahora hay una columna más.

- [ ] **Step 3: Agregar barra flotante**

Al final del div raíz (antes del `</div>` de cierre), agregar:

```blade
{{-- ── BARRA FLOTANTE DE SELECCIÓN ─────────────────────────────────── --}}
@if(count($selectedContacts) > 0)
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40"
         x-data
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4">
        <div class="flex items-center gap-3 bg-gray-900 text-white rounded-2xl px-5 py-3 shadow-2xl shadow-black/40 border border-gray-700">
            <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="text-sm font-semibold">
                <span class="text-indigo-400">{{ count($selectedContacts) }}</span>
                {{ count($selectedContacts) === 1 ? 'cliente seleccionado' : 'clientes seleccionados' }}
            </span>
            <button wire:click="clearSelection"
                    class="text-xs text-gray-400 hover:text-white border border-gray-600 hover:border-gray-400 rounded-lg px-3 py-1.5 transition">
                Deseleccionar todo
            </button>
            <button wire:click="openBulkModal"
                    class="flex items-center gap-1.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl px-4 py-1.5 transition">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                </svg>
                Enviar mensaje
            </button>
        </div>
    </div>
@endif
```

- [ ] **Step 4: Verificar que la vista renderiza sin errores**

```bash
php artisan route:list --name=customers
```

Resultado esperado: ruta listada sin errores de compilación.

- [ ] **Step 5: Commit**

```bash
git add resources/views/livewire/customers/customer-list.blade.php
git commit -m "feat: add checkboxes and floating selection bar to customer list"
```

---

## Task 3: Agregar modal de envío masivo (2 pasos + resultado)

**Files:**
- Modify: `resources/views/livewire/customers/customer-list.blade.php`

### Contexto

- El modal usa `$showBulkModal`, `$bulkStep`, `$selectedTemplate`, `$bulkMessage`, `$sendErrors`, `$sendingTotal`.
- `getBulkTemplates()` es un método público del componente — se llama con `$this->getBulkTemplates()` desde `@php` o se pasa desde `render()`.
- Para paso 3 (resultado): `count($sendErrors) === 0` significa éxito total; si hay errores, los muestra como lista.
- El modal usa Alpine.js para la transición de entrada.

- [ ] **Step 1: Pasar templates a la vista desde render()**

En `app/Livewire/Customers/CustomerList.php`, en el método `render()`, agregar `$bulkTemplates` al compact:

```php
$bulkTemplates = $this->getBulkTemplates();

return view('livewire.customers.customer-list', compact(
    'customers', 'stats', 'services', 'staffMembers', 'branches', 'resolveStatus', 'bulkTemplates'
));
```

- [ ] **Step 2: Agregar el modal en la vista**

Agregar ANTES de la barra flotante `@if(count($selectedContacts) > 0)` (al final del div raíz):

```blade
{{-- ── MODAL ENVÍO MASIVO ───────────────────────────────────────────── --}}
@if($showBulkModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-data
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/50" wire:click="closeBulkModal"></div>

        {{-- Dialog --}}
        <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 shrink-0">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Envío masivo por WhatsApp</h2>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ count($selectedContacts) }} {{ count($selectedContacts) === 1 ? 'destinatario' : 'destinatarios' }} seleccionados
                    </p>
                </div>
                <button wire:click="closeBulkModal"
                        class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Indicador de pasos (solo en paso 1 y 2) --}}
            @if($bulkStep < 3)
                <div class="flex items-center px-5 py-3 bg-gray-50 border-b border-gray-100 shrink-0">
                    {{-- Paso 1 --}}
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $bulkStep === 1 ? 'bg-indigo-600 text-white' : 'bg-green-100 text-green-600' }}">
                            {{ $bulkStep > 1 ? '✓' : '1' }}
                        </div>
                        <span class="text-xs font-medium {{ $bulkStep === 1 ? 'text-indigo-600' : 'text-green-600' }}">
                            Redactar mensaje
                        </span>
                    </div>
                    <div class="flex-1 h-px bg-gray-200 mx-3"></div>
                    {{-- Paso 2 --}}
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $bulkStep === 2 ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                            2
                        </div>
                        <span class="text-xs font-medium {{ $bulkStep === 2 ? 'text-indigo-600' : 'text-gray-400' }}">
                            Confirmar envío
                        </span>
                    </div>
                </div>
            @endif

            {{-- Cuerpo scrolleable --}}
            <div class="overflow-y-auto flex-1 px-5 py-4">

                {{-- ── PASO 1: Redactar ── --}}
                @if($bulkStep === 1)
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Elegí una plantilla</p>
                    <div class="grid grid-cols-2 gap-2 mb-4">
                        @foreach($bulkTemplates as $key => $tpl)
                            <button wire:click="selectTemplate('{{ $key }}')"
                                    class="text-left border-2 rounded-xl p-3 transition
                                        {{ $selectedTemplate === $key
                                            ? 'border-indigo-500 bg-indigo-50'
                                            : 'border-gray-200 hover:border-indigo-200 hover:bg-gray-50' }}">
                                <div class="text-lg mb-1">{{ $tpl['emoji'] }}</div>
                                <div class="text-xs font-semibold text-gray-800">{{ $tpl['title'] }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $tpl['desc'] }}</div>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between mb-1.5">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Mensaje</p>
                        <span class="text-xs text-gray-400">{{ strlen($bulkMessage) }} / 4096</span>
                    </div>
                    <textarea wire:model="bulkMessage"
                              rows="4"
                              placeholder="Escribí o editá el mensaje aquí..."
                              class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm text-gray-800 resize-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"></textarea>
                    @error('bulkMessage')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                @endif

                {{-- ── PASO 2: Confirmar ── --}}
                @if($bulkStep === 2)
                    @php
                        $selectedContactsData = \App\Models\Contact::whereIn('id', $selectedContacts)
                            ->get(['id', 'name', 'phone']);
                    @endphp

                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3.5 mb-4">
                        <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide mb-1.5">Mensaje a enviar</p>
                        <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $bulkMessage }}</p>
                    </div>

                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                        Destinatarios ({{ count($selectedContacts) }})
                    </p>
                    <div class="border border-gray-200 rounded-xl overflow-hidden mb-4 max-h-44 overflow-y-auto">
                        @foreach($selectedContactsData as $sc)
                            <div class="flex items-center gap-2.5 px-3 py-2 border-b border-gray-100 last:border-b-0">
                                @php
                                    $colors = ['bg-indigo-500','bg-violet-500','bg-pink-500','bg-rose-500','bg-orange-500','bg-amber-500','bg-emerald-500','bg-teal-500','bg-cyan-500','bg-sky-500'];
                                    $sc_color = $colors[$sc->id % count($colors)];
                                @endphp
                                <div class="w-6 h-6 {{ $sc_color }} rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($sc->name ?? $sc->phone, 0, 1)) }}
                                </div>
                                <span class="text-sm text-gray-800 font-medium flex-1 truncate">{{ $sc->name ?? '(sin nombre)' }}</span>
                                <span class="text-xs text-gray-400">{{ $sc->phone }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                        <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-2.694-.833-3.464 0L3.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        Los mensajes se enviarán inmediatamente por WhatsApp. Esta acción no se puede deshacer.
                    </div>
                @endif

                {{-- ── PASO 3: Resultado ── --}}
                @if($bulkStep === 3)
                    <div class="flex flex-col items-center text-center py-6 gap-3">
                        @if(count($sendErrors) === 0)
                            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-base font-bold text-gray-900">
                                ¡Mensajes enviados!
                            </p>
                            <p class="text-sm text-gray-500">
                                Se enviaron {{ $sendingTotal }} mensaje{{ $sendingTotal !== 1 ? 's' : '' }} correctamente.
                            </p>
                        @else
                            <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center">
                                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-2.694-.833-3.464 0L3.35 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                            <p class="text-base font-bold text-gray-900">Envío completado con errores</p>
                            <p class="text-sm text-gray-500">
                                Se enviaron {{ $sendingTotal - count($sendErrors) }} de {{ $sendingTotal }} mensajes.
                            </p>
                            <div class="w-full text-left mt-2">
                                <p class="text-xs font-semibold text-red-600 mb-1.5">No se pudo enviar a:</p>
                                <ul class="text-xs text-gray-600 space-y-0.5">
                                    @foreach($sendErrors as $errName)
                                        <li class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-red-400 rounded-full shrink-0"></span>
                                            {{ $errName }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between px-5 py-3.5 border-t border-gray-100 shrink-0">
                @if($bulkStep === 1)
                    <button wire:click="closeBulkModal"
                            class="text-sm text-gray-500 hover:text-gray-700 font-medium border border-gray-200 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                        Cancelar
                    </button>
                    <button wire:click="nextStep"
                            @disabled(strlen($bulkMessage) === 0)
                            class="flex items-center gap-1.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2 transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Siguiente
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                @elseif($bulkStep === 2)
                    <button wire:click="prevStep"
                            class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 font-medium border border-gray-200 rounded-lg px-4 py-2 hover:bg-gray-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Volver a editar
                    </button>
                    <button wire:click="sendBulk"
                            wire:loading.attr="disabled"
                            class="flex items-center gap-2 text-sm font-semibold bg-green-600 hover:bg-green-700 text-white rounded-xl px-5 py-2 transition disabled:opacity-60">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" wire:loading.remove wire:target="sendBulk">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.558 4.14 1.535 5.878L0 24l6.304-1.511A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.978 0-3.82-.527-5.406-1.443l-.386-.23-4.002.958.99-3.903-.253-.4A9.962 9.962 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        </svg>
                        <span wire:loading.remove wire:target="sendBulk">
                            Confirmar y enviar {{ count($selectedContacts) }} {{ count($selectedContacts) === 1 ? 'mensaje' : 'mensajes' }}
                        </span>
                        <span wire:loading wire:target="sendBulk">Enviando...</span>
                    </button>
                @else
                    {{-- Paso 3: resultado --}}
                    <div></div>
                    <button wire:click="closeBulkModalAndClear"
                            class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-2 transition">
                        Cerrar
                    </button>
                @endif
            </div>

        </div>
    </div>
@endif
```

- [ ] **Step 3: Verificar sintaxis**

```bash
php -l app/Livewire/Customers/CustomerList.php
```

Resultado esperado: `No syntax errors detected`

- [ ] **Step 4: Commit**

```bash
git add app/Livewire/Customers/CustomerList.php resources/views/livewire/customers/customer-list.blade.php
git commit -m "feat: add 2-step bulk WhatsApp send modal with templates and confirmation"
```

---

## Task 4: Verificación funcional

- [ ] **Step 1: Verificar checkboxes y barra flotante**

Navegar a `/clientes`. Confirmar:
- Hay una columna de checkbox como primera columna de la tabla
- Al marcar un checkbox de fila, la barra flotante aparece en la parte inferior con "N clientes seleccionados"
- El checkbox del header selecciona/deselecciona todos los de la página
- El botón "Deseleccionar todo" limpia la selección y oculta la barra

- [ ] **Step 2: Verificar modal Paso 1**

Seleccionar 2+ contactos y hacer clic en "Enviar mensaje":
- El modal se abre mostrando el paso 1
- Las 6 plantillas se muestran en grid 2 columnas
- Al hacer clic en una plantilla, el textarea se llena con su texto
- El texto es editable
- El botón "Siguiente" está deshabilitado si el textarea está vacío
- Al escribir texto, el botón "Siguiente" se habilita
- El contador de caracteres se actualiza

- [ ] **Step 3: Verificar modal Paso 2**

Con texto escrito, hacer clic en "Siguiente":
- El modal avanza al paso 2
- Se muestra el preview del mensaje en caja índigo
- Se muestra la lista de destinatarios seleccionados con avatar y teléfono
- Se muestra el aviso en amber
- El botón "← Volver a editar" regresa al paso 1 conservando el texto

- [ ] **Step 4: Verificar envío y resultado**

Hacer clic en "Confirmar y enviar":
- El botón muestra "Enviando..." y se deshabilita
- Cuando termina, aparece el paso 3 con resultado (éxito o errores)
- El botón "Cerrar" cierra el modal y limpia la selección (barra flotante desaparece)
- Los mensajes enviados deben aparecer en la bandeja de entrada del contacto

- [ ] **Step 5: Commit final**

```bash
git add .
git commit -m "feat: bulk WhatsApp messaging complete - checkboxes, floating bar, 2-step modal"
```

---

## Notas de implementación

- **`closeBulkModalAndClear()`**: método explícito que cierra el modal y limpia la selección. Usado en el botón "Cerrar" del paso 3 para evitar ambigüedad con múltiples llamadas en `wire:click`.
- **`@disabled(strlen($bulkMessage) === 0)`** en el botón "Siguiente": es sintaxis HTML estándar soportada por Blade. El atributo `disabled` se agrega cuando la condición es true.
- **Paso 2 ejecuta una query extra** (`Contact::whereIn('id', $selectedContacts)`) dentro del blade para mostrar la lista de destinatarios. Esta query es pequeña (máx. los IDs seleccionados de la página actual) y no hay N+1.
- **`sendBulk` usa inyección de dependencias de Livewire**: el método recibe `SendWhatsAppMessage $action` como parámetro — Livewire 3 resuelve esto automáticamente via el container de Laravel.
