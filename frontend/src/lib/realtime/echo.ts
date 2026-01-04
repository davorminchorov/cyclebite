import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

declare global {
  interface Window {
    Pusher: typeof Pusher
    Echo: Echo<'reverb'>
  }
}

export interface EchoConfig {
  token: string
  appKey?: string
  host?: string
  port?: number
  scheme?: 'http' | 'https'
}

export function initializeEcho(config: EchoConfig): Echo<'reverb'> | null {
  if (typeof window === 'undefined') {
    return null
  }

  window.Pusher = Pusher

  const echo = new Echo({
    broadcaster: 'reverb',
    key: config.appKey ?? process.env.NEXT_PUBLIC_REVERB_APP_KEY,
    wsHost: config.host ?? process.env.NEXT_PUBLIC_REVERB_HOST ?? 'localhost',
    wsPort: config.port ?? (Number(process.env.NEXT_PUBLIC_REVERB_PORT) || 8080),
    wssPort: config.port ?? (Number(process.env.NEXT_PUBLIC_REVERB_PORT) || 8080),
    forceTLS: (config.scheme ?? process.env.NEXT_PUBLIC_REVERB_SCHEME) === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/api/broadcasting/auth',
    auth: {
      headers: {
        Authorization: `Bearer ${config.token}`,
      },
    },
  })

  window.Echo = echo
  return echo
}

export function getEcho(): Echo<'reverb'> | null {
  if (typeof window === 'undefined') {
    return null
  }
  return window.Echo ?? null
}

export function disconnectEcho(): void {
  const echo = getEcho()
  if (echo) {
    echo.disconnect()
  }
}
