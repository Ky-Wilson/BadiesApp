<?php

use App\Models\Settings;

function settings(){
    $settings = Settings::find(1);
    return $settings;
}