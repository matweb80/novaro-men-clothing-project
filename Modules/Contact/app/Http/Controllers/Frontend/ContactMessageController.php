<?php

namespace Modules\Contact\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;

class ContactMessageController extends Controller
{
    public function create()
    {
        $this->seo()
            ->setTitle('تماس با ما' . ' | ' . config('app.persian_name'))
            ->setDescription(
                config('app.name') . ' Shopping Website\'s Contact Us Page'
            );

        SEOMeta::setKeywords(
            'Contact Us, Contact Us Page, خرید, صفحه تماس با ما, تماس با ما, '
                . config('app.name')
                . ', '
                . config('app.persian_name')
        );

        return view('home.contact-us');
    }
}
