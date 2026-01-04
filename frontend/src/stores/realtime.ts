import { create } from 'zustand'

export type ConnectionStatus = 'disconnected' | 'connecting' | 'connected' | 'reconnecting'

interface RealtimeState {
  status: ConnectionStatus
  lastConnectedAt: Date | null
  reconnectAttempts: number

  setStatus: (status: ConnectionStatus) => void
  setConnected: () => void
  setDisconnected: () => void
  setReconnecting: () => void
  incrementReconnectAttempts: () => void
  resetReconnectAttempts: () => void
}

export const useRealtimeStore = create<RealtimeState>((set) => ({
  status: 'disconnected',
  lastConnectedAt: null,
  reconnectAttempts: 0,

  setStatus: (status) => set({ status }),

  setConnected: () =>
    set({
      status: 'connected',
      lastConnectedAt: new Date(),
      reconnectAttempts: 0,
    }),

  setDisconnected: () => set({ status: 'disconnected' }),

  setReconnecting: () =>
    set((state) => ({
      status: 'reconnecting',
      reconnectAttempts: state.reconnectAttempts + 1,
    })),

  incrementReconnectAttempts: () =>
    set((state) => ({
      reconnectAttempts: state.reconnectAttempts + 1,
    })),

  resetReconnectAttempts: () => set({ reconnectAttempts: 0 }),
}))
