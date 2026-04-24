<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('courriers:verifier-retard')->dailyAt('08:00');