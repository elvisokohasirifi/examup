<div x-data="examActivityMonitor({ disableCopyPaste: @js($exam->disable_copy_paste), requireFullscreen: @js($exam->require_fullscreen), expiresAt: @js($attempt?->expires_at?->toIso8601String()), attemptActive: @js($attempt !== null && ! $attempt->isFinished()), attemptId: @js($attempt?->id), autosaveIntervalSeconds: @js($exam->autosave_interval_seconds), questionExpiresAt: @js($this->currentQuestionExpiresAt), questionTimerEnabled: @js($this->questionTimerEnabled) })" x-effect="syncQuestionTimer(@js($this->currentQuestionExpiresAt), @js($this->questionTimerEnabled), @js($attempt !== null && ! $attempt->isFinished()))" x-on:exam-navigation-confirmed.window="leaveExam()" x-on:exam-submitted.window="disableHistoryGuard(); clearDraft()" class="mx-auto max-w-5xl px-4 py-8" wire:poll.10s="refreshAttemptState">
    <div class="rounded-[2rem] border border-white/70 bg-white/85 p-6 shadow-[0_20px_80px_rgba(15,23,42,0.12)] backdrop-blur">
        <div class="mb-4 flex justify-end"><x-language-switcher variant="exam" /></div>
        @if ($isUnavailable)
            <div class="mx-auto flex max-w-xl flex-col items-center py-10 text-center sm:py-16">
                <div class="grid size-20 place-items-center rounded-[1.75rem] bg-amber-100 text-4xl shadow-sm">&#9203;</div>
                <p class="mt-7 text-xs font-semibold uppercase tracking-[0.28em] text-amber-700">{{ __('exam.unavailable') }}</p>
                <h1 class="mt-3 font-serif text-3xl text-slate-900 sm:text-4xl">{{ __('exam.link_expired') }}</h1>
                <p class="mt-4 max-w-md text-sm leading-7 text-slate-600">{{ $unavailableMessage }}</p>
                <div class="mt-8 rounded-2xl bg-slate-50 px-5 py-4 text-sm leading-6 text-slate-600">
                    {{ __('exam.contact_sender') }}
                </div>
            </div>
        @else
        <div class="flex flex-col gap-4 border-b border-amber-100 pb-6 md:flex-row md:items-end md:justify-between">
            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-700">{{ __('exam.online_exam') }}</p>
                <h1 class="font-serif text-3xl text-slate-900">{{ $exam->title }}</h1>
                @if ($exam->description)
                    <p class="max-w-3xl whitespace-pre-line text-sm leading-6 text-slate-600">{{ $exam->description }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-stretch gap-3">
                <div data-network-status role="status" aria-live="polite" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                    <div class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">{{ __('exam.network_status') }}</div>
                    <div class="mt-1 font-semibold text-slate-900"><span x-text="networkStatus">{{ __('exam.checking_connection') }}</span> <span aria-hidden="true">&middot;</span> <span x-text="networkStrength">{{ __('exam.checking') }}</span></div>
                    <div x-show="networkDetail" x-text="networkDetail" class="mt-1 max-w-64 text-xs leading-5 text-slate-500"></div>
                </div>
                @if ($attempt)
                    <div class="rounded-2xl bg-slate-950 px-4 py-3 text-sm text-white">
                        <div class="font-semibold">{{ __('exam.status', ['status' => str_replace('_', ' ', $attempt->status)]) }}</div>
                        @if (! $attempt->isFinished())
                            <div class="mt-1 text-xs text-slate-300" x-text="draftStatus">{{ __('exam.saving_answers') }}</div>
                        @endif
                        @if ($this->timeRemaining !== null && ! $attempt->isFinished())
                            <div x-show="timeRemaining !== null" class="text-amber-300">{{ __('exam.time_remaining') }} <span x-text="formatDuration(timeRemaining)">{{ gmdate('H:i:s', $this->timeRemaining) }}</span></div>
                        @endif
                        @if ($this->currentQuestionTimeRemaining !== null && ! $attempt->isFinished())
                            <div x-show="questionTimeRemaining !== null" class="text-sky-300">{{ __('exam.question_timer') }} <span x-text="formatDuration(questionTimeRemaining)">{{ gmdate('H:i:s', $this->currentQuestionTimeRemaining) }}</span></div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if (! $attempt)
            <div class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_0.8fr]">
                <div class="rounded-3xl bg-slate-50 p-6">
                    <h2 class="text-xl font-semibold text-slate-900">{{ __('exam.before_begin') }}</h2>
                    <div class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                        @if ($exam->instructions)
                            <p class="whitespace-pre-line">{{ $exam->instructions }}</p>
                        @endif
                        <p>{{ __('exam.questions', ['count' => $this->questionsShownToCandidate]) }}</p>
                        <p>{{ __('exam.display', ['mode' => $exam->display_mode === 'all' ? __('exam.all_questions') : __('exam.one_question')]) }}</p>
                        @if ($exam->display_mode === 'one_at_a_time' && ! $exam->allow_back_navigation)
                            <p>{{ __('exam.no_back_previous') }}</p>
                            <p>{{ __('exam.answer_before_next') }}</p>
                        @endif
                        @if ($exam->usesPerQuestionTimer())
                            <p>{{ __('exam.per_question_timer') }}</p>
                        @endif
                        @if ($exam->time_limit_minutes)
                            <p>{{ __('exam.time_limit', ['minutes' => $exam->time_limit_minutes]) }}</p>
                        @endif
                        @if ($exam->require_fullscreen)
                            <p x-show="!fullscreenUnsupported">{{ __('exam.fullscreen_required') }}</p>
                            <div x-show="fullscreenUnsupported" class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-700">
                                {{ __('exam.fullscreen_unsupported') }}
                            </div>
                        @endif
                        <p>{{ __('exam.activity_recorded') }}</p>
                        @if ($exam->expires_at)
                            <p>{{ __('exam.available_until', ['date' => $exam->expires_at->format('M j, Y g:i A')]) }}</p>
                        @endif
                        <p>{{ __('exam.autosave', ['seconds' => $exam->autosave_interval_seconds]) }}</p>
                    </div>
                </div>

                @if ($resumableAttempt)
                    <div class="space-y-4 rounded-3xl bg-amber-50 p-6">
                        <h2 class="text-xl font-semibold text-slate-900">{{ __('exam.resume_saved') }}</h2>
                        <p class="text-sm leading-6 text-slate-600">{{ __('exam.resume_email') }}</p>
                        <label class="block text-sm font-medium text-slate-700">
                            {{ __('exam.email') }}
                            <input type="email" wire:model="candidate.student_email" class="mt-2 w-full rounded-2xl border border-amber-200 bg-white px-4 py-3 outline-none ring-0 focus:border-amber-400" />
                        </label>
                        @error('candidate.student_email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        <button type="button" x-on:click="resumeExam()" class="inline-flex rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('exam.resume_exam') }}</button>
                        <button type="button" wire:click="startNewAttempt" class="block text-sm font-medium text-slate-700 underline decoration-amber-400 underline-offset-4">{{ __('exam.new_attempt') }}</button>
                    </div>
                @else
                <form x-on:submit.prevent="beginAttempt()" class="space-y-4 rounded-3xl bg-amber-50 p-6">
                    <h2 class="text-xl font-semibold text-slate-900">{{ __('exam.student_details') }}</h2>
                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('exam.full_name') }}
                        <input type="text" wire:model="candidate.student_name" class="mt-2 w-full rounded-2xl border border-amber-200 bg-white px-4 py-3 outline-none ring-0 focus:border-amber-400" />
                    </label>
                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('exam.email') }}
                        <input type="email" wire:model="candidate.student_email" class="mt-2 w-full rounded-2xl border border-amber-200 bg-white px-4 py-3 outline-none ring-0 focus:border-amber-400" />
                    </label>
                    @if ($exam->show_index_number_field)
                        <label class="block text-sm font-medium text-slate-700">
                            {{ __('exam.index_number') }}
                            <input type="text" wire:model="candidate.student_index_number" class="mt-2 w-full rounded-2xl border border-amber-200 bg-white px-4 py-3 outline-none ring-0 focus:border-amber-400" />
                        </label>
                    @endif
                    @error('candidate.student_name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @error('candidate.student_email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @error('candidate.student_index_number') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @error('fullscreen') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    <button type="submit" class="inline-flex rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('exam.start_exam') }}</button>
                </form>
                @endif
            </div>
        @else
            <div class="mt-8 space-y-6">
                @if ($attempt->isFinished())
                    <div class="rounded-3xl bg-emerald-50 p-6 text-sm text-slate-700">
                        <h2 class="text-2xl font-semibold text-slate-900">{{ __('exam.exam_submitted') }}</h2>
                        <p class="mt-3">{{ __('exam.responses_recorded') }}</p>
                        @if ($exam->show_score_to_student)
                            <p class="mt-2">{{ __('exam.score', ['score' => $attempt->formattedScore(), 'maximum' => $attempt->formattedMaxScore(), 'percentage' => $attempt->formattedScorePercentage()]) }}</p>
                        @endif
                        @if ($exam->show_correct_answers_to_student)
                            <div class="mt-4 space-y-4">
                                @foreach ($attempt->answers->whereIn('question_id', $this->questions->pluck('id')) as $answer)
                                    <div class="rounded-2xl bg-white p-4">
                                        <p class="font-semibold text-slate-900">{{ $answer->question?->prompt }}</p>
                                        @php
                                            $studentAnswer = $answer->question?->isMultipleChoice()
                                                ? $answer->question->options
                                                    ->whereIn('id', $answer->selected_option_ids ?? [])
                                                    ->pluck('label')
                                                    ->implode(', ')
                                                : $answer->answer_text;
                                        @endphp
                                        <p class="mt-2 text-slate-700">{{ __('exam.your_answer', ['answer' => filled($studentAnswer) ? $studentAnswer : __('exam.no_answer')]) }}</p>
                                        <p class="mt-2">{{ __('exam.correct', ['result' => $answer->is_correct ? __('exam.yes') : __('exam.no')]) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-slate-50 p-4">
                        <div class="text-sm text-slate-600">
                            {{ __('exam.progress', ['current' => min($currentQuestionIndex + 1, $this->questions->count()), 'total' => $this->questions->count()]) }}
                        </div>
                        @if ($exam->display_mode === 'one_at_a_time' && ! $exam->allow_back_navigation)
                            <div class="rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-amber-800">
                                {{ __('exam.no_backtracking') }}
                            </div>
                        @endif
                        <div>
                            <button type="button" x-on:click="requestSubmission()" x-bind:disabled="navigationPending" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-60">{{ __('exam.submit_exam') }}</button>
                        </div>
                    </div>

                    @error('currentQuestionResponse')
                        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            {{ $message }}
                        </div>
                    @enderror

                    @foreach ($this->visibleQuestions as $question)
                        @php
                            $displayQuestionNumber = $exam->display_mode === 'one_at_a_time'
                                ? $currentQuestionIndex + 1
                                : $loop->iteration;
                        @endphp
                        <section wire:key="question-{{ $question->id }}" class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">{{ __('exam.question', ['number' => $displayQuestionNumber]) }}</p>
                                    <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $question->prompt }}</h2>
                                    @if ($question->help_text)
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $question->help_text }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($this->questionTimerEnabled && $this->currentQuestionTimeRemaining !== null)
                                        <div class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">
                                            <span x-text="@js(__('exam.moves_on_in', ['time' => ''])) + formatDuration(questionTimeRemaining)">{{ __('exam.moves_on_in', ['time' => gmdate('H:i:s', $this->currentQuestionTimeRemaining)]) }}</span>
                                        </div>
                                    @endif
                                    <div class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ __('exam.points', ['points' => $question->formattedPoints()]) }}</div>
                                </div>
                            </div>

                            @if ($question->isMultipleChoice())
                                <div class="mt-6 grid gap-3">
                                    @foreach ($question->options as $option)
                                        <label class="flex items-start gap-3 rounded-2xl border border-slate-200 p-4 hover:border-amber-300">
                                            @if ($question->allows_multiple_selection)
                                                <input
                                                    type="checkbox"
                                                    wire:model="responses.{{ $question->id }}.selected_options.{{ $option->id }}"
                                                    data-exam-response
                                                    data-question-id="{{ $question->id }}"
                                                    data-response-type="multiple"
                                                    data-option-id="{{ $option->id }}"
                                                    x-on:change="saveDraft()"
                                                    class="mt-1 size-4 border-slate-300 text-amber-500 focus:ring-amber-400"
                                                />
                                            @else
                                                <input
                                                    type="radio"
                                                    wire:model="responses.{{ $question->id }}.selected_option_id"
                                                    value="{{ $option->id }}"
                                                    data-exam-response
                                                    data-question-id="{{ $question->id }}"
                                                    data-response-type="single"
                                                    x-on:change="saveDraft()"
                                                    class="mt-1 size-4 border-slate-300 text-amber-500 focus:ring-amber-400"
                                                />
                                            @endif
                                            <span class="text-sm leading-6 text-slate-700">{{ $option->label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <textarea
                                    wire:model="responses.{{ $question->id }}.answer_text"
                                    rows="5"
                                    data-exam-response
                                    data-question-id="{{ $question->id }}"
                                    data-response-type="text"
                                    x-on:input.debounce.300ms="saveDraft()"
                                    class="mt-6 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm leading-6 text-slate-800 outline-none focus:border-amber-400"
                                    placeholder="{{ __('exam.answer_placeholder') }}"
                                ></textarea>
                            @endif

                            @if ($exam->display_mode === 'one_at_a_time')
                                <div class="mt-8 flex items-center justify-between gap-3 border-t border-slate-100 pt-5">
                                    <div>
                                        @if ($exam->allow_back_navigation && $currentQuestionIndex > 0)
                                            <button type="button" x-on:click="previousQuestion()" x-bind:disabled="navigationPending" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 disabled:cursor-not-allowed disabled:opacity-60">{{ __('exam.previous') }}</button>
                                        @endif
                                    </div>
                                    @if ($currentQuestionIndex < max($this->questions->count() - 1, 0))
                                        <button type="button" x-on:click="nextQuestion()" x-bind:disabled="navigationPending" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-60"><span x-text="navigationPending ? @js(__('exam.saving')) : @js(__('exam.next'))">{{ __('exam.next') }}</span></button>
                                    @endif
                                </div>
                            @endif
                        </section>
                    @endforeach

                @endif
            </div>
        @endif
        @endif
    </div>

    @if ($showFullscreenExitWarning)
        <div class="z-[60] bg-red-950/55 px-4 py-6" style="position: fixed; inset: 0; display: flex; min-height: 100dvh; width: 100vw; align-items: center; justify-content: center;" role="alertdialog" aria-modal="true" aria-labelledby="fullscreen-exit-title">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                @if ($fullscreenUnsupported)
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-700">{{ __('exam.monitoring_alert') }}</p>
                    <h2 id="fullscreen-exit-title" class="mt-2 text-2xl font-semibold text-slate-900">{{ __('exam.moved_away') }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('exam.fullscreen_auto_submit_prefix') }}<span class="font-semibold text-red-700" x-text="secondsUntilFullscreenSubmission">15</span> {{ __('exam.seconds') }}</p>
                @else
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-700">{{ __('exam.fullscreen_required_title') }}</p>
                    <h2 id="fullscreen-exit-title" class="mt-2 text-2xl font-semibold text-slate-900">{{ __('exam.left_fullscreen') }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('exam.return_fullscreen_prefix') }}<span class="font-semibold text-red-700" x-text="secondsUntilFullscreenSubmission">15</span> {{ __('exam.seconds') }}</p>
                    <div class="mt-6 flex justify-end">
                        <button type="button" x-on:click="returnToFullscreen()" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('exam.return_to_fullscreen') }}</button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if ($showSubmitConfirmation)
        <div class="z-50 bg-slate-950/45 px-4 py-6" style="position: fixed; inset: 0; display: flex; min-height: 100dvh; width: 100vw; align-items: center; justify-content: center;" role="dialog" aria-modal="true" aria-labelledby="submit-confirmation-title">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">{{ __('exam.final_check') }}</p>
                <h2 id="submit-confirmation-title" class="mt-2 text-2xl font-semibold text-slate-900">{{ __('exam.submit_question') }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('exam.submission_irreversible') }}</p>
                <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <label class="flex items-start gap-3 text-sm leading-6 text-slate-700">
                        <input type="checkbox" wire:model="honorCodeAccepted" class="mt-1 size-4 rounded border-amber-300 text-amber-600 focus:ring-amber-400" />
                        <span>{{ __('exam.honor_code') }} <span class="font-semibold text-red-700">{{ __('exam.required') }}</span></span>
                    </label>
                    @error('honorCodeAccepted')
                        <p class="mt-3 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>
                <label class="mt-5 block text-sm font-medium text-slate-700">
                    {{ __('exam.integrity_disclosure') }} <span class="font-normal text-slate-500">{{ __('exam.optional') }}</span>
                    <textarea wire:model="honorCodeDisclosure" rows="4" maxlength="5000" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-800 outline-none focus:border-amber-400" placeholder="{{ __('exam.integrity_placeholder') }}"></textarea>
                </label>
                @error('honorCodeDisclosure')
                    <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>
                @enderror
                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <button type="button" wire:click="cancelSubmission" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">{{ __('exam.keep_reviewing') }}</button>
                    <button type="button" x-on:click="submitExam()" x-bind:disabled="navigationPending" class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-60">{{ __('exam.confirm_submit') }}</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showNavigationWarning)
        <div class="z-[70] bg-slate-950/60 px-4 py-6" style="position: fixed; inset: 0; display: flex; min-height: 100dvh; width: 100vw; align-items: center; justify-content: center;" role="alertdialog" aria-modal="true" aria-labelledby="navigation-warning-title">
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">{{ __('exam.exam_in_progress') }}</p>
                <h2 id="navigation-warning-title" class="mt-2 text-2xl font-semibold text-slate-900">{{ __('exam.leave_exam_question') }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('exam.leave_exam_description') }}</p>
                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <button type="button" wire:click="cancelNavigationWarning" class="rounded-full bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">{{ __('exam.stay_on_exam') }}</button>
                    <button type="button" wire:click="confirmNavigationAway" class="rounded-full border border-red-200 px-4 py-2.5 text-sm font-medium text-red-700 transition hover:bg-red-50">{{ __('exam.leave_exam') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
