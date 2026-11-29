    async function act(action: SessionAction, answer?: unknown) {
        if (!state || inFlight.current) return;
        const payload = pending.current ?? { request_id: crypto.randomUUID(), version: state.session.version, exercise_id: state.exercise.id, action, ...(action === 'answer' ? { answer } : {}) };
        pending.current = payload; inFlight.current = true; setBusy(true); setError('');
        try {
            const response = await sessionAction(sessionId, payload);
            if (!alive.current) return;
            pending.current = null; setConflict(false); setState(response);
            if (response.feedback?.code === 'hint') { setHint(response.feedback.message); setHintOpen(true); }
            else { setFeedback(response.feedback ?? null); setHint(''); setHintOpen(false); }
            if (response.feedback?.code === 'correct' && response.exercise.attempt.completed_at && response.session.status === 'completed' && (response.session.mode === 'practice' || !response.session.trainer.supports_steps)) setSettling(true);
            if (payload.action === 'finish') { setFinishOpen(false); setSettling(false); }
            requestAnimationFrame(() => { if (response.feedback?.code !== 'hint' && response.feedback?.code !== 'correct') document.querySelector<HTMLInputElement>('.practice-session input[aria-invalid="true"]')?.select(); });
        } catch (failure) {
            if (!alive.current) return;
            const apiError = failure as ApiError;
            setError(Object.values(apiError.errors ?? {}).flat()[0] ?? apiError.message);
            if (apiError.status && apiError.status < 500) { pending.current = null; setConflict(apiError.status === 409); }
        } finally { inFlight.current = false; if (alive.current) setBusy(false); }
    }
