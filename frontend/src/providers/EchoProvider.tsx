'use client'

import {
  createContext,
  useContext,
  useEffect,
  useState,
  useCallback,
  type ReactNode,
} from 'react'
import type Echo from 'laravel-echo'

import { initializeEcho, disconnectEcho } from '@/lib/realtime/echo'
import { useRealtimeStore } from '@/stores/realtime'

interface EchoContextValue {
  echo: Echo<'reverb'> | null
  connected: boolean
  reconnect: () => void
}

const EchoContext = createContext<EchoContextValue>({
  echo: null,
  connected: false,
  reconnect: () => {},
})

export interface EchoProviderProps {
  children: ReactNode
  token: string | null
}

export function EchoProvider({ children, token }: EchoProviderProps) {
  const [echo, setEcho] = useState<Echo<'reverb'> | null>(null)
  const [connected, setConnected] = useState(false)
  const { setConnected: setStoreConnected, setDisconnected, setReconnecting } = useRealtimeStore()

  const initConnection = useCallback(() => {
    if (!token) {
      return null
    }

    const echoInstance = initializeEcho({ token })
    if (!echoInstance) {
      return null
    }

    return echoInstance
  }, [token])

  const reconnect = useCallback(() => {
    setReconnecting()
    disconnectEcho()

    const newInstance = initConnection()
    if (newInstance) {
      setEcho(newInstance)
    }
  }, [initConnection, setReconnecting])

  useEffect(() => {
    if (!token) {
      setEcho(null)
      setConnected(false)
      setDisconnected()
      return
    }

    const echoInstance = initConnection()
    if (!echoInstance) {
      return
    }

    setEcho(echoInstance)

    // Connection status tracking via Pusher
    const pusher = echoInstance.connector.pusher

    pusher.connection.bind('connected', () => {
      setConnected(true)
      setStoreConnected()
    })

    pusher.connection.bind('disconnected', () => {
      setConnected(false)
      setDisconnected()
    })

    pusher.connection.bind('connecting', () => {
      setReconnecting()
    })

    pusher.connection.bind('error', (error: unknown) => {
      console.error('WebSocket connection error:', error)
      setDisconnected()
    })

    return () => {
      disconnectEcho()
      setConnected(false)
      setDisconnected()
    }
  }, [token, initConnection, setStoreConnected, setDisconnected, setReconnecting])

  return (
    <EchoContext.Provider value={{ echo, connected, reconnect }}>
      {children}
    </EchoContext.Provider>
  )
}

export function useEcho() {
  const context = useContext(EchoContext)
  if (!context) {
    throw new Error('useEcho must be used within an EchoProvider')
  }
  return context
}
