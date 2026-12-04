<?php

// Fuso horário único da aplicação (PHP). O MySQL é alinhado via SET time_zone na conexão.
const APP_TIMEZONE = 'America/Sao_Paulo';

date_default_timezone_set(APP_TIMEZONE);
