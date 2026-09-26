# ObraLink ERP — App Android (Capacitor)

App nativa Android (`com.ObraLink.erp`) que consume la API Sanctum de Laravel.

## Requisitos

1. **Android Studio** (Hedgehog o superior) con SDK + emulador o teléfono USB
2. Node 18+ y **pnpm**
3. Laravel de `erp-v3` escuchando en todas las interfaces:

```bash
cd C:\proyecto_personal\personales\erp-v3
php artisan serve --host=0.0.0.0 --port=8001
```

## Configurar API (importante)

Edita `mobile/.env` **antes** de `cap:sync`:

| Dónde corre la app | `VITE_API_URL` |
|---|---|
| Emulador Android | `http://10.0.2.2:8001/api` |
| Teléfono físico (misma WiFi) | `http://192.168.x.x:8001/api` (IP de tu PC) |

Luego regenera el bundle:

```bash
cd mobile
pnpm install
pnpm run cap:sync
```

La app Android ya tiene **HTTP cleartext** habilitado para desarrollo.

## Abrir en Android Studio y generar APK

```bash
cd mobile
pnpm run cap:open
```

En Android Studio:

1. Espera el Gradle Sync
2. Elige emulador o dispositivo
3. **Run** (▶) para instalar
4. O **Build → Build Bundle(s) / APK(s) → Build APK(s)**

APK debug típico:

`mobile/android/app/build/outputs/apk/debug/app-debug.apk`

## Login demo

`admin@obralink.demo` / `password`

## Pantallas

Inicio, **Mi perfil** (editar datos + contraseña), ventas/req/OC, inventario, entradas/salidas, clientes/proveedores/productos.

## Scripts

| Comando | Qué hace |
|---|---|
| `pnpm run cap:sync` | `vite build` + copia a `android/` |
| `pnpm run cap:open` | Abre el proyecto en Android Studio |
| `pnpm run dev` | Solo web (puerto 5175), no es el APK |

## Después de cambiar Vue o `.env`

Siempre vuelve a ejecutar:

```bash
pnpm run cap:sync
```

y reinstala/Run desde Android Studio.

## Fuera de alcance (v1)

Play Store / firma release, iOS, cola offline completa.
