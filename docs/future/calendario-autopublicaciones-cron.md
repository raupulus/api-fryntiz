# Calendario de autopublicaciones anuales (cron + IA)

> **Estado:** pendiente. Sin fecha; no bloquea el despliegue.

## Qué se quiere

Disponer de un **calendario de fechas especiales / efemérides por plataforma** (`Platform`) conectado a una **tarea cron** para que cada año, al llegar una fecha marcada, el sistema genere automáticamente una nueva entrada de contenido (`Content`) para esa plataforma.

### Ejemplo de uso

En `laguialinux.com`, el cumpleaños de Debian es el **16 de agosto** (anunciado en 1993). Cada año, ese día:

1. El cron detecta que hay una efeméride activa para la plataforma `laguialinux.com`.
2. Calcula automáticamente los años transcurridos desde el año de origen (`año_actual - 1993`).
3. Genera una entrada propia del año en curso indicando los años que cumple Debian, explicando el concepto y dando contexto relevante, sin limitarse a copiar el texto del año anterior.

## Uso de la IA ya integrada

Para evitar publicar textos idénticos cada año y reducir el trabajo manual, la generación debería apoyarse en la infraestructura de IA multi-provider que ya existe en el panel (`app/Services/Ai/`, `AiTextProvider`, `AiImageProvider` y sus `Providers/`):

- **Texto y estructura:** redactar el artículo usando un prompt base configurado en la efeméride, inyectando variables dinámicas (nombre de la plataforma, fecha, año actual, años cumplidos, tono/idioma, categoría).
- **Metadatos SEO:** generar título, descripción, slug y etiquetas (`ContentSeo`) adaptados al año actual.
- **Imagen destacada (opcional):** permitir generar o reutilizar una imagen asociada mediante `AiImageProvider`, respetando la identidad de la plataforma.
- **Selección de provider:** poder elegir qué proveedor/modelo de IA usar por defecto o por efeméride (con posibilidad de fallback si un provider falla).

## Qué hay que decidir antes de implementarlo

1. **Publicación directa vs. borrador previo.**
   - Opción A: publicar automáticamente el mismo día a una hora configurada.
   - Opción B: generar el contenido como borrador (`draft`) con N días de antelación (o el mismo día) y enviar una notificación al administrador para revisarlo antes de publicar.
   - Lo ideal es que sea configurable por evento (`auto_publish: bool` + `lead_days: int`).
2. **Modelo de datos de la efeméride.**
   - Campos mínimos por registro: `platform_id`, `title`, `month` (1-12), `day` (1-31), `origin_year` (nullable, para calcular aniversarios), `prompt_instructions`, `content_type_id`, `category_id`, `tags`, `ai_provider` (nullable para usar el predeterminado), `generate_image` (bool), `auto_publish` (bool), `is_active` (bool), `last_generated_year` (para garantizar idempotencia).
   - Valorar si en el futuro se soportarán otras recurrencias además de anual (por ejemplo, fechas móviles como el Día del Programador —día 256 del año— o el primer sábado de un mes).
3. **Idempotencia y control de errores.**
   - Guardar el historial de ejecuciones (año, `content_id` generado, estado, error si falló) para no duplicar entradas si el cron se relanza.
   - Las llamadas a proveedores de IA deben ejecutarse en un **Job en cola**, nunca de forma síncrona dentro del comando cron.
4. **Control de calidad y no repetición.**
   - Pasar al prompt los títulos/resúmenes de los años anteriores (si existen) para pedir un enfoque fresco y evitar contenido duplicado de cara a SEO.
5. **Interfaz en Filament.**
   - Gestionable desde `PlatformResource` (RelationManager o sección dedicada) y/o un recurso propio con vista de calendario en el panel Admin.
   - Acción manual «Generar borrador de prueba» para validar el prompt y el resultado antes de esperar a la fecha real.

## Dónde tocar cuando se aborde

| Sitio | Qué |
|---|---|
| `database/migrations/` | Tabla de efemérides por plataforma y tabla/registro de ejecuciones |
| `app/Models/` | Modelo de evento programado vinculado a `Platform` y `Content` |
| `app/Services/Ai/` y `app/Services/Content/` | Servicio orquestador que construye el prompt, invoca `AiTextProvider` / `AiImageProvider` y crea la entrada (`Content`, `ContentPage`, `ContentSeo`) |
| `app/Jobs/` | Job asíncrono por efeméride para generar la entrada con reintentos y manejo de errores |
| `app/Console/Commands/` y `routes/console.php` | Comando Artisan diario en el scheduler que detecta efemérides pendientes y despacha los Jobs |
| `app/Filament/Admin/` | Gestión de efemérides por plataforma y acción de prueba manual |
| `docs/info/` | Documentar el módulo y el comando programado en `docs/info/commands.md` |

---

> Creado: 2026-12-11 · Última revisión: 2026-12-11
