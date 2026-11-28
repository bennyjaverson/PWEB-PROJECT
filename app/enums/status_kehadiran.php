<?php

namespace app\Enums;

enum status_kehadiran: string{
    case HADIR = 'Hadir';
    case SAKIT = 'Sakit';
    case IZIN = 'Izin';
    case ALPHA = 'Alpha';
}
