<?php

namespace app\enums;

enum status_kehadiran: string{
    case HADIR = 'Hadir';
    case SAKIT = 'Sakit';
    case IZIN = 'Izin';
    case ALPHA = 'Alpha';
}