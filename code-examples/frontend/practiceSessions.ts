import { request } from './http';
import type { ExerciseLessons } from '../types/materials';
import type { FractionPartition } from '../types/practice';
import type { PracticeCenter, SessionDetails, SessionHistory, SessionOptions, SessionState, Trainer } from '../types/practiceSessions';

const base = '/api/practice';
export const trainers = () => request<{ trainers: Trainer[] }>(`${base}/trainers`);
export const practiceCenter = () => request<PracticeCenter>(`${base}/overview?timezone=${encodeURIComponent(Intl.DateTimeFormat().resolvedOptions().timeZone)}`);
export const createSession = (options: SessionOptions, requestId: string) => request<SessionState>(`${base}/sessions`, { method: 'POST', body: JSON.stringify({ ...options, request_id: requestId }) });
export const getSession = (id: number, step?: string) => request<SessionState>(`${base}/sessions/${id}${step ? `?step=${encodeURIComponent(step)}` : ''}`);
export const sessionAction = (id: number, payload: Record<string, unknown>) => request<SessionState | { discarded: true }>(`${base}/sessions/${id}/actions`, { method: 'POST', body: JSON.stringify(payload) });
export const tryPartition = (id: number, exerciseId: number, denominator: number) => request<FractionPartition>(`${base}/sessions/${id}/partition?exercise_id=${exerciseId}&denominator=${denominator}`);
export const exerciseLessons = (id: number, exerciseId: number, code?: string) => request<ExerciseLessons>(`${base}/sessions/${id}/materials?exercise_id=${exerciseId}${code ? `&code=${encodeURIComponent(code)}` : ''}`);
export const markReading = (id: number, exerciseId: number) => request<unknown>(`${base}/sessions/${id}/reading`, { method: 'POST', body: JSON.stringify({ exercise_id: exerciseId }) });
export const sessionHistory = (page: number) => request<SessionHistory>(`${base}/sessions?page=${page}`);
export const sessionDetails = (id: number, page: number) => request<SessionDetails>(`${base}/sessions/${id}/details?page=${page}`);
