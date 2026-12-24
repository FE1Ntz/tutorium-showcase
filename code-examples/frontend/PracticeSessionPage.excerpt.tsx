    async function act(action: SessionAction, answer?: unknown) {
        if (!state || inFlight.current) return;
        const payload = pending.current ?? { request_id: crypto.randomUUID(), version: state.session.version, exercise_id: state.exercise.id, action, ...(action === 'answer' ? { answer } : {}) };
        pending.current = payload; inFlight.current = true; setBusy(true); setError('');
        try {
            const result = await sessionAction(sessionId, payload);
            if (!alive.current) return;
            if ('discarded' in result) { pending.current = null; setFinishOpen(false); const target = leaving.current; leaving.current = null; leaveDiscarded(target); return; }
            const response = result;
            pending.current = null; setConflict(false); setState(response);
            if (response.feedback?.code === 'hint') setHint(response.feedback.message);
            else { setFeedback(response.feedback ?? null); if (response.feedback?.code === 'correct') setHint(''); }
            if (payload.action === 'breakdown') setHint('');
            if (response.feedback?.code === 'correct' && response.exercise.attempt.completed_at && response.session.status === 'completed' && answerOnly(response)) setSettling(true);
            if (payload.action === 'finish') {
                setFinishOpen(false); setSettling(false);
                const target = leaving.current; leaving.current = null;
                if (target === 'back') { setPopGuard(null); history.go(-2); }
                else if (target === 'overview') navigate('/practice');
            }
            requestAnimationFrame(() => { if (response.feedback?.code !== 'hint' && response.feedback?.code !== 'correct') document.querySelector<HTMLInputElement>('#exercise-form input[aria-invalid="true"]')?.select(); });
        } catch (failure) {
            if (!alive.current) return;
            const apiError = failure as ApiError;
            // Gone: the session ended empty (e.g. after 10 idle minutes) and was deleted.
            if (apiError.status === 404) { pending.current = null; setFinishOpen(false); leaveDiscarded(null); return; }
            if (apiError.status === 409) {
                // The session may have been finished meanwhile (e.g. after 10 minutes without activity): show its result instead of an error.
                const fresh = await getSession(sessionId).catch(() => null);
                if (alive.current && fresh && fresh.session.status !== 'active') {
                    pending.current = null; setState(fresh); setConflict(false); setError(''); setFeedback(null); setHint(''); setFinishOpen(false);
                    return;
                }
            }
            setError(Object.values(apiError.errors ?? {}).flat()[0] ?? apiError.message);
            if (apiError.status && apiError.status < 500) { pending.current = null; setConflict(apiError.status === 409); }
        } finally { inFlight.current = false; if (alive.current) setBusy(false); }
    }
