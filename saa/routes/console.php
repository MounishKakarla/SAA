<?php

use Illuminate\Support\Facades\Schedule;

// Example: Clean expired sessions daily
Schedule::command('auth:clear-resets')->daily();
