<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyDetails;
use App\Models\Master;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str; 

class CompanyDetailsController extends Controller
{
    public function index()
    {
        $data = CompanyDetails::firstOrCreate();
        return view('admin.company.index',compact('data'));
    }

    public function update(Request $request)
    {
        $data = CompanyDetails::find($request->id);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'business_name' => 'nullable|max:255',
            'email1' => 'nullable|email|max:255',
            'email2' => 'nullable|email|max:255',
            'phone1' => 'nullable|string|max:20',
            'phone2' => 'nullable|string|max:20',
            'phone3' => 'nullable|string|max:20',
            'phone4' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'tawkto' => 'nullable|string|max:255',
            'vat_percent' => 'nullable|string|max:255',
            'google_appstore_link' => 'nullable|string|max:255',
            'google_play_link' => 'nullable|string|max:255',
            'footer_link' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:10',
            'google_map' => 'nullable|string',
            'copyright' => 'nullable|string',
            'company_reg_number' => 'nullable|string',
            'vat_number' => 'nullable|string',
            'fav_icon' => 'nullable|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'company_logo' => 'nullable|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'footer_logo' => 'nullable|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('fav_icon')) {
            if ($data->fav_icon && file_exists(public_path('images/company/' . $data->fav_icon))) {
                unlink(public_path('images/company/' . $data->fav_icon));
            }
            $favIconName = rand(100000, 999999) . '_fav_icon.' . $request->fav_icon->extension();
            $request->fav_icon->move(public_path('images/company'), $favIconName);
            $data->fav_icon = $favIconName;
        }

        if ($request->hasFile('company_logo')) {
            if ($data->company_logo && file_exists(public_path('images/company/' . $data->company_logo))) {
                unlink(public_path('images/company/' . $data->company_logo));
            }
            $companyLogoName = rand(100000, 999999) . '_company_logo.' . $request->company_logo->extension();
            $request->company_logo->move(public_path('images/company'), $companyLogoName);
            $data->company_logo = $companyLogoName;
        }

        if ($request->hasFile('footer_logo')) {
            if ($data->footer_logo && file_exists(public_path('images/company/' . $data->footer_logo))) {
                unlink(public_path('images/company/' . $data->footer_logo));
            }
            $footerLogoName = rand(100000, 999999) . '_footer_logo.' . $request->footer_logo->extension();
            $request->footer_logo->move(public_path('images/company'), $footerLogoName);
            $data->footer_logo = $footerLogoName;
        }

        $data->company_name = $request->company_name;
        $data->business_name = $request->business_name;
        $data->email1 = $request->email1;
        $data->email2 = $request->email2;
        $data->phone1 = $request->phone1;
        $data->phone2 = $request->phone2;
        $data->phone3 = $request->phone3;
        $data->phone4 = $request->phone4;
        $data->whatsapp = $request->whatsapp;
        $data->address1 = $request->address1;
        $data->address2 = $request->address2;
        $data->website = $request->website;
        $data->facebook = $request->facebook;
        $data->instagram = $request->instagram;
        $data->twitter = $request->twitter;
        $data->linkedin = $request->linkedin;
        $data->youtube = $request->youtube;
        $data->tawkto = $request->tawkto;
        $data->vat_percent = $request->vat_percent;
        $data->google_appstore_link = $request->google_appstore_link;
        $data->google_play_link = $request->google_play_link;
        $data->footer_link = $request->footer_link;
        $data->currency = $request->currency;
        $data->footer_content = $request->footer_content;
        $data->google_map = $request->google_map;
        $data->company_reg_number = $request->company_reg_number;
        $data->vat_number = $request->vat_number;
        $data->opening_time = $request->opening_time;
        $data->account_number = $request->account_number;
        $data->sort_code = $request->sort_code;
        $data->bank = $request->bank;
        $data->copyright = $request->copyright;

        $data->save();

        return redirect()->back()->with('success', 'Company details updated successfully.');
    }

    public function aboutUs()
    {       
        $data = Master::where('name', 'about1')->first();
        return view('admin.company.about_us', compact('data'));
    }

    public function aboutUsUpdate(Request $request)
    {
        $request->validate([
            'about_us' => 'required|string',
        ]);

        $data = Master::where('name', 'about1')->first();
        $data->long_title = $request->top_content;
        $data->long_description = $request->about_us;
        $data->short_description = $request->bottom_content;

        // Image upload
        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image');
            $imageName = mt_rand(10000000, 99999999) . '.webp';
            $destinationPath = public_path('images/about/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            Image::make($uploadedFile)
                ->resize(800, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80)
                ->save($destinationPath . $imageName);

            $data->image = $imageName;
        }

        // meta data update
        $data->meta_title = $request->meta_title;
        $data->meta_description = $request->meta_description;
        $data->meta_keywords = $request->meta_keywords;
        if ($request->hasFile('meta_image')) {
            $uploadedFile = $request->file('meta_image');
            $metaImageName = mt_rand(10000000, 99999999) . '.webp';
            $destinationPath = public_path('images/meta_image/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            Image::make($uploadedFile)
                ->resize(1200, 630, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80)
                ->save($destinationPath . $metaImageName);

            $data->meta_image = $metaImageName;
        }
        // meta data update
        $data->save();

        return redirect()->back()->with('success', 'About us updated successfully.');
    }


    public function foodChoice()
    {       
        $foodChoice = Master::where('name', 'foodChoice')->first();
        return view('admin.company.foodChoice', compact('foodChoice'));
    }

    public function foodChoiceUpdate(Request $request)
    {
        $request->validate([
            'foodChoice' => 'required|string',
        ]);

        $companyDetails = Master::where('name', 'foodChoice')->first();
        $companyDetails->long_description = $request->foodChoice;
        $companyDetails->short_description = $request->foodtable;
        $companyDetails->short_title = $request->short_title;
        $companyDetails->save();

        return redirect()->back()->with('success', 'Food Choice updated successfully.');
    }


    public function fees()
    {
        $fees = Master::firstOrCreate(['name' => 'fees']);
        return view('admin.company.fees', compact('fees'));
    }

    public function feesUpdate(Request $request)
    {
        $request->validate([
            'fees' => 'required|string',
            'image' => 'nullable|file|mimes:pdf|max:5120', // 5 MB
        ]);

        $companyDetails = Master::firstOrCreate(['name' => 'fees']);
        $companyDetails->long_description = $request->fees;

        if ($request->hasFile('image')) {
            // delete old file
            $oldPath = public_path('images/master/' . $companyDetails->image);
            if ($companyDetails->image && file_exists($oldPath)) {
                unlink($oldPath);
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.pdf';

            $destination = public_path('images/master');
            if (!file_exists($destination)) {
                mkdir($destination, 0775, true);
            }

            $file->move($destination, $filename);
            $companyDetails->image = $filename;
        }

        $companyDetails->save();

        return redirect()->back()->with('success', 'Fees updated successfully.');
    }



    public function facilities()
    {
        $facilities = Master::firstOrCreate(['name' => 'nurseryFacilities']);

        // Seed the form with saved features; fall back to the current hardcoded ones
        $features = json_decode($facilities->long_description ?? '', true);
        if (!is_array($features) || empty($features)) {
            $features = [
                ['icon' => '🚗', 'title' => 'Parking', 'text' => 'Ample on-site parking for families.'],
                ['icon' => 'bi bi-basket3-fill', 'title' => 'Creative & Messy Play Zone', 'text' => 'Children can paint, craft and explore textures in a fun, safe space.'],
                ['icon' => 'bi bi-droplet-fill', 'title' => 'Learning & Activity Rooms', 'text' => 'Room design for early learning activities.'],
                ['icon' => 'bi bi-shield-lock-fill', 'title' => 'Secure Access', 'text' => 'Intercom and secure entry systems.'],
                ['icon' => 'bi bi-phone-fill', 'title' => 'Family App', 'text' => 'Daily updates: photos, naps, meals & messaging.'],
                ['icon' => 'bi bi-tree-fill', 'title' => 'Outdoor Play', 'text' => 'Age-appropriate gardens and play spaces.'],
            ];
        }

        return view('admin.company.facilities', compact('facilities', 'features'));
    }

    public function facilitiesUpdate(Request $request)
    {



        $request->validate([
            'short_title'        => 'nullable|string|max:255',
            'long_title'         => 'nullable|string|max:255',
            'short_description'  => 'nullable|string|max:1000',
            'meta_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'features'           => 'nullable|array',
            'features.*.icon'    => 'nullable|string|max:100',
            'features.*.title'   => 'required_with:features|string|max:255',
            'features.*.text'    => 'nullable|string|max:255',
        ]);

        $facilities = Master::firstOrCreate(['name' => 'nurseryFacilities']);
        $facilities->short_title       = $request->short_title;
        $facilities->long_title        = $request->long_title;
        $facilities->short_description = $request->short_description;

        // Save features as JSON in long_description (rows without a title are dropped)
        $features = collect($request->input('features', []))
            ->filter(fn ($f) => !empty($f['title']))
            ->values()
            ->map(fn ($f) => [
                'icon'  => $f['icon'] ?? '',
                'title' => $f['title'],
                'text'  => $f['text'] ?? '',
            ])
            ->toArray();

        $facilities->long_description = empty($features) ? null : json_encode($features);

        if ($request->hasFile('meta_image')) {
            // delete old file
            $oldPath = public_path('images/meta_image/' . $facilities->meta_image);
            if ($facilities->meta_image && file_exists($oldPath)) {
                unlink($oldPath);
            }

            $file = $request->file('meta_image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '.' . $file->getClientOriginalExtension();

            $destination = public_path('images/meta_image');
            if (!file_exists($destination)) {
                mkdir($destination, 0775, true);
            }

            $file->move($destination, $filename);
            $facilities->meta_image = $filename;
        }

        $facilities->save();

        return redirect()->back()->with('success', 'Facilities section updated successfully.');
    }

    public function jobInfo()
    {       
        $data = Master::where('name', 'jobInfo')->first();
        return view('admin.company.jobInfo', compact('data'));
    }

    public function jobInfoUpdate(Request $request)
    {
        $request->validate([
            'long_description' => 'required|string',
            'feature_image' => 'nullable|image|mimes:jpeg,png,webp,jpg|max:2048',
        ]);

        $companyDetails = Master::where('name', 'jobInfo')->first();
        $companyDetails->long_description = $request->long_description;
        $companyDetails->short_title = $request->short_title;

            if ($request->hasFile('feature_image')){
                $file = $request->file('feature_image');
                $filename = mt_rand(100000,999999).'.webp';
                $path = public_path('images/content/');
                if(!file_exists($path)) mkdir($path,0755,true);

                Image::make($file)
                    ->fit(1000, 700)
                    ->encode('webp', 70)
                    ->save($path . $filename);
                $companyDetails->image = $filename;
            }


        $companyDetails->save();

        return redirect()->back()->with('success', 'Job info updated successfully.');
    }




    public function privacyPolicy()
    {
        $companyDetails = CompanyDetails::select('privacy_policy')->first();
        return view('admin.company.privacy', compact('companyDetails'));
    }

    public function privacyPolicyUpdate(Request $request)
    {
        $request->validate([
            'privacy_policy' => 'required|string',
        ]);

        $companyDetails = CompanyDetails::first();
        $companyDetails->privacy_policy = $request->privacy_policy;
        $companyDetails->save();

        Cache::forget('company_privacy');

        return redirect()->back()->with('success', 'Privacy policy updated successfully.');
    }

    public function termsAndConditions()
    {
        $companyDetails = CompanyDetails::select('terms_and_conditions')->first();
        return view('admin.company.terms', compact('companyDetails'));
    }

    public function termsAndConditionsUpdate(Request $request)
    {
        $request->validate([
            'terms_and_conditions' => 'required|string',
        ]);

        $companyDetails = CompanyDetails::first();
        $companyDetails->terms_and_conditions = $request->terms_and_conditions;
        $companyDetails->save();

        Cache::forget('company_terms');

        return redirect()->back()->with('success', 'Terms and conditions updated successfully.');
    }

    public function mailBody()
    {
        $companyDetails = CompanyDetails::select('mail_body')->first();
        return view('admin.company.mail_body', compact('companyDetails'));
    }

    public function mailBodyUpdate(Request $request)
    {
        $request->validate([
            'mail_body' => 'required',
        ]);

        $companyDetails = CompanyDetails::first();
        $companyDetails->mail_body = $request->mail_body;
        $companyDetails->save();

        return redirect()->back()->with('success', 'Updated successfully.');
    }

    public function seoMeta()
    {
        $companyDetails = CompanyDetails::first();
        return view('admin.company.seo-meta', compact('companyDetails'));
    }

    public function seoMetaUpdate(Request $request)
    {
        $request->validate([
            'google_site_verification' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $companyDetails = CompanyDetails::first();
        if (!$companyDetails) {
            $companyDetails = new CompanyDetails();
        }

        $companyDetails->google_site_verification = $request->google_site_verification;
        $companyDetails->meta_title = $request->meta_title;
        $companyDetails->meta_description = $request->meta_description;
        $companyDetails->meta_keywords = $request->meta_keywords;

        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            $metaImage = $request->file('meta_image');
            $metaImageName = 'meta_' . time() . '.webp';
            $path = public_path('images/company/meta/');

            // Ensure directory exists
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            // Delete old image if exists
            if ($companyDetails->meta_image && file_exists($path . $companyDetails->meta_image)) {
                unlink($path . $companyDetails->meta_image);
            }

            // Process and save new image
            Image::make($metaImage)
                ->resize(1200, 630, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80)
                ->save($path . $metaImageName);

            $companyDetails->meta_image = $metaImageName;
        }

        $companyDetails->save();

        return redirect()->back()->with('success', 'SEO Meta fields updated successfully.');
    }

}
