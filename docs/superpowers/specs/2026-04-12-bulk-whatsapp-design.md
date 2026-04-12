# Design Spec: Envío Masivo WhatsApp desde Base de Clientes

**Fecha:** 2026-04-12  
**Estado:** Aprobado  
**Acceso:** Solo administradores (hereda el acceso de la sección `/clientes`)

---

## 1. Objetivo

Permitir al administrador seleccionar manualmente uno o más clientes de la Base de Clientes y enviarles un mensaje de WhatsApp personalizado usando plantillas predefinidas, con un flujo de confirmación en dos pasos para evitar envíos accidentales.

---

## 2. Flujo de Usuario

```
1. Admin marca checkboxes en filas de la tabla
   ↓
2. Aparece barra flotante "N clientes seleccionados" + botón "Enviar mensaje"
   ↓
3. Se abre modal — Paso 1: elegir plantilla + editar texto
   ↓
4. Clic en "Siguiente" → Paso 2: revisar destinatarios + advertencia
   ↓
5. Clic en "Confirmar y enviar" → envío uno a uno con feedback de progreso
   ↓
6. Modal muestra resultado: "X enviados, Y errores" → cierre
```

---

## 3. Cambios en la Tabla

- Nueva columna de checkbox como **primera columna** del `<thead>` y de cada `<tbody tr>`
- Checkbox en el header = seleccionar/deseleccionar todos los de la página actual
- Filas seleccionadas se resaltan con `bg-indigo-50`
- La barra flotante aparece/desaparece según `count($selectedContacts) > 0`

---

## 4. Barra Flotante

Se renderiza al pie de la página (posición `fixed bottom-6 left-1/2 -translate-x-1/2`) cuando hay al menos 1 contacto seleccionado. Contiene:
- Ícono de personas + texto "**N** clientes seleccionados"
- Botón "Deseleccionar todo" (llama a `clearSelection()`)
- Botón "Enviar mensaje" indigo (abre el modal, llama a `openBulkModal()`)

---

## 5. Plantillas Predefinidas

6 plantillas hardcodeadas en el componente (no en BD — son plantillas genéricas de campaña, distintas a las `message_templates` de la bandeja que son por cliente). Cada plantilla tiene: `key`, `emoji`, `title`, `description`, `body`.

| Key | Emoji | Título | Texto por defecto |
|-----|-------|--------|-------------------|
| `sin_verte` | 👋 | Tanto tiempo sin verte | "¡Hola! 👋 Hace tiempo que no te vemos por aquí y nos gustaría saber cómo estás. Te esperamos con los mejores servicios. ¡Reservá tu turno y te esperamos con gusto! 😊" |
| `oferta` | 🎉 | Oferta especial | "¡Hola! 🎉 Tenemos una oferta especial para ti. Esta semana contamos con descuentos exclusivos en nuestros servicios. ¡No te lo pierdas y reservá tu turno ahora! ✨" |
| `novedad` | 📢 | Novedad / Nuevo servicio | "¡Hola! 📢 Tenemos novedades para ti. Incorporamos nuevos servicios que creemos que te van a encantar. ¡Pasate a conocerlos y reservá tu cita! 🙌" |
| `visitanos` | 🏠 | Visítanos | "¡Hola! 🏠 Te invitamos a visitarnos. Nuestro equipo está listo para atenderte con todo el cariño de siempre. ¡Reservá tu turno y te esperamos! 💫" |
| `felicitacion` | 🎂 | Felicitación | "¡Hola! 🎂 Queremos felicitarte en este día especial. Gracias por confiar en nosotros. ¡Tenemos un regalo especial esperándote, pasate a visitarnos! 🥳" |
| `personalizado` | ✍️ | Mensaje personalizado | "" (campo vacío, el admin escribe desde cero) |

El admin puede editar el texto de cualquier plantilla antes de enviar. Límite: 4096 caracteres (límite de WhatsApp).

---

## 6. Modal — Paso 1: Redactar

- **Header:** "Envío masivo por WhatsApp" + subtítulo "N destinatarios seleccionados"
- **Indicador de pasos:** paso 1 activo, paso 2 pendiente
- **Grid de plantillas:** 2 columnas, 6 cards. Al hacer clic en una card, carga su texto en el textarea y la marca como seleccionada (borde índigo).
- **Textarea editable:** `wire:model="bulkMessage"` — muestra el texto de la plantilla, editable.
- **Contador de caracteres:** `strlen($bulkMessage) / 4096`
- **Botones footer:** "Cancelar" + "Siguiente → Revisar envío" (deshabilitado si `$bulkMessage` está vacío)

---

## 7. Modal — Paso 2: Confirmar

- **Indicador de pasos:** paso 1 completado (✓), paso 2 activo
- **Preview del mensaje:** caja índigo con el texto final
- **Lista de destinatarios:** scroll si hay muchos, muestra avatar + nombre + teléfono
- **Advertencia:** caja amber "Los mensajes se enviarán inmediatamente por WhatsApp. Esta acción no se puede deshacer."
- **Botones footer:** "← Volver a editar" + "Confirmar y enviar N mensajes" (verde, llama a `sendBulk()`)

---

## 8. Envío y Feedback

### Mecanismo de envío

`sendBulk()` itera sobre `$selectedContacts` y para cada `contact_id`:
1. Busca la `Conversation` del contacto (`contact_id` + `client_id`). Si no existe, la crea.
2. Llama a `SendWhatsAppMessage::execute($conversation, $this->bulkMessage)`.
3. Registra éxito o error.

### Feedback durante envío

Mientras el método `sendBulk()` se ejecuta, Livewire muestra estado de carga mediante `wire:loading` en el botón: texto cambia a "Enviando..." y el botón queda deshabilitado. El loop es síncrono — no se puede emitir progreso parcial mid-request. Las propiedades `$sendingProgress` y `$sendingTotal` se usan solo para construir el mensaje de resultado final, no para mostrar avance en tiempo real.

### Resultado final

Al terminar, el modal muestra una pantalla de resultado:
- ✅ Si todo exitoso: "Se enviaron N mensajes correctamente"
- ⚠️ Si hubo errores: "Se enviaron X de N mensajes. Y errores."
- Botón "Cerrar" que cierra el modal y limpia la selección.

---

## 9. Propiedades del Componente (agregadas a CustomerList)

```php
// ── Selección ─────────────────────────────────────────────────────────────
public array  $selectedContacts = [];  // IDs de contactos seleccionados
public bool   $selectAll        = false;

// ── Modal bulk ────────────────────────────────────────────────────────────
public bool   $showBulkModal    = false;
public int    $bulkStep         = 1;        // 1 = redactar, 2 = confirmar, 3 = resultado
public string $selectedTemplate = '';
public string $bulkMessage      = '';
public int    $sendingProgress  = 0;
public int    $sendingTotal     = 0;
public array  $sendErrors       = [];
```

### Métodos nuevos

| Método | Descripción |
|--------|-------------|
| `toggleContact(int $id)` | Agrega/quita un contacto de `$selectedContacts` |
| `toggleSelectAll()` | Selecciona/deselecciona todos los IDs de la página actual |
| `clearSelection()` | Vacía `$selectedContacts` y resetea `$selectAll` |
| `openBulkModal()` | Inicializa el modal en paso 1 y abre |
| `selectTemplate(string $key)` | Carga el texto de la plantilla en `$bulkMessage` |
| `nextStep()` | Valida que `$bulkMessage` no esté vacío y avanza al paso 2 |
| `prevStep()` | Vuelve al paso 1 |
| `sendBulk(SendWhatsAppMessage $action)` | Itera contactos, envía y actualiza progreso |
| `closeBulkModal()` | Cierra modal, limpia estado bulk pero mantiene selección |

### `updatedSelectAll()`
Cuando el checkbox del header cambia, sincroniza `$selectedContacts` con todos los IDs de la página actual.

---

## 10. Archivos a Crear/Modificar

| Acción | Archivo |
|--------|---------|
| MODIFICAR | `app/Livewire/Customers/CustomerList.php` — nuevas propiedades y métodos |
| MODIFICAR | `resources/views/livewire/customers/customer-list.blade.php` — checkboxes, barra flotante, modal |

No se necesitan migraciones ni modelos nuevos.

---

## 11. Decisiones de Diseño

- **Plantillas hardcodeadas en el componente** (no en BD): son plantillas genéricas de campaña que cualquier negocio puede usar. Las `message_templates` de la bandeja son personalizadas por cliente para respuestas rápidas; estas son diferentes.
- **Envío síncrono con progreso**: el queue driver actual es `sync`. El loop de envío actualiza `$sendingProgress` en cada iteración; Livewire refleja el cambio en tiempo real via polling o re-render.
- **Conversación se crea si no existe**: para contactos nuevos que nunca enviaron un mensaje, se crea la conversación para poder enviar y registrar el mensaje en el historial.
- **Selección por página**: el checkbox "seleccionar todos" aplica solo a la página visible, no a toda la base de datos (evitar envíos masivos accidentales a cientos de contactos a la vez).
- **Límite de caracteres**: 4096 (límite de la API de WhatsApp para mensajes de texto).
