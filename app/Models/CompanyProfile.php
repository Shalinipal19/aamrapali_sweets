<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
   protected $guarded = [];

   protected $fillable = [
    'company_name',
    'company_email',
    'company_contact',
    'company_address',
    'company_logo',
    'company_favicon',
    'facebook_link',
    'twitter_link',
    'linkedin_link',
    'instagram_link',
    'youtube_link',
];

}
