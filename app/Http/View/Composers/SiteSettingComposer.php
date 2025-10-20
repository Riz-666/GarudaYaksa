<?php

namespace App\Http\View\Composers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class SiteSettingComposer
{
    public function compose(View $view)
    {
        $setting = SiteSetting::first();
        $view->with('siteSetting', $setting);
    }
}
