---
paths:
  - 'app/Http/Middleware/**,app/Http/Controllers/**,resources/views/**'
---

# Views

## Session-backed application locale
ExamUP supports only en and fr via config('app.supported_locales'). Set the locale in the web middleware from the session and use the locale.store route with the shared language-switcher component; do not infer a language from unvalidated request input.
