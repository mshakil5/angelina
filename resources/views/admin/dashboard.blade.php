@extends('admin.master')

@section('content')
<!-- =====================================================
     HOMEPAGE CONTENT GUIDE  (static page - no DB needed)
     ===================================================== -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark"><i class="fas fa-book-open text-primary mr-2"></i> Homepage Content Guide</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Homepage Guide</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">

    <!-- ===== Intro ===== -->
    <div class="callout callout-info">
      <h5><i class="icon fas fa-info-circle"></i> What this page is for</h5>
      <p class="mb-0">
        This guide shows you how to update every section of the <strong>public website homepage</strong>
        directly from this admin.
      </p>
    </div>

    <!-- ===== Quick navigation ===== -->
    <div class="card card-outline card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-map-signs mr-2"></i> Quick Navigation</h3>
      </div>
      <div class="card-body">
        <ul class="nav nav-pills flex-column nav-pills--guide">
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-slider"><i class="fas fa-sliders-h mr-2"></i> 1. Hero Slider (top of homepage)</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-about"><i class="fas fa-child mr-2"></i> 2. About &amp; Age Groups section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-facilities"><i class="fas fa-tree mr-2"></i> 3. Nursery Facilities section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-rooms"><i class="fas fa-door-open mr-2"></i> 4. Our Rooms section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-reviews"><i class="fas fa-star mr-2"></i> 5. Parent Reviews section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-gallery"><i class="fas fa-images mr-2"></i> 6. Gallery section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-faq"><i class="fas fa-question-circle mr-2"></i> 7. FAQ section</a></li>
          <li class="nav-item mb-1"><a class="nav-link" href="#sec-contact"><i class="fas fa-map-marker-alt mr-2"></i> 8. Contact &amp; Map section</a></li>
          <li class="nav-item"><a class="nav-link" href="#sec-notes"><i class="fas fa-exclamation-triangle mr-2"></i> 9. Important notes (read me)</a></li>
        </ul>
        <hr>
        <h6 class="text-uppercase text-muted">Homepage section &rarr; Admin menu at a glance</h6>
        <div class="table-responsive">
          <table class="table table-bordered table-striped mb-0">
            <thead>
              <tr>
                <th style="width: 30%;">Homepage section</th>
                <th style="width: 45%;">What the visitor sees</th>
                <th style="width: 25%;">Where to edit it</th>
              </tr>
            </thead>
            <tbody>
              <tr><td><strong>Hero Slider</strong></td><td>Large rotating photos at the very top</td><td>Sidebar &rarr; <span class="badge badge-primary">Sliders</span></td></tr>
              <tr><td><strong>About / Age Groups</strong></td><td>3 photos + age-group tabs (Babies, Toddlers, Preschool)</td><td>Sidebar &rarr; <span class="badge badge-primary">Age Group Homepage</span></td></tr>
              <tr><td><strong>Nursery Facilities</strong></td><td>Facilities heading, intro text, photo</td><td>Sidebar &rarr; <span class="badge badge-primary">Settings</span> (partly fixed)</td></tr>
              <tr><td><strong>Our Rooms</strong></td><td>Sliding cards of nursery rooms</td><td>Sidebar &rarr; <span class="badge badge-primary">Contents</span> &rarr; Room</td></tr>
              <tr><td><strong>Parent Reviews</strong></td><td>Rotating parent quotes</td><td>Sidebar &rarr; <span class="badge badge-primary">Client Reviews</span></td></tr>
              <tr><td><strong>Gallery</strong></td><td>Photo grid ("A glimpse of our nursery")</td><td>Sidebar &rarr; <span class="badge badge-primary">Contents</span> &rarr; Galleries</td></tr>
              <tr><td><strong>FAQ</strong></td><td>Question / answer accordion</td><td>Sidebar &rarr; <span class="badge badge-primary">Settings</span> &rarr; FAQ</td></tr>
              <tr><td><strong>Contact &amp; Map</strong></td><td>Address, phone, email + Google map</td><td>Sidebar &rarr; <span class="badge badge-primary">Settings</span> &rarr; Company Details</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ===== 1. SLIDER ===== -->
    <div class="card card-outline card-primary" id="sec-slider">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">1</span> Hero Slider &mdash; top of the homepage</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Sliders</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Sliders</strong></p>

        <h5>What this section controls</h5>
        <p>The large photo carousel at the very top of the homepage. Each slide shows one full-width photo with a heading, a short text and an optional "Learn more" button.</p>

        <h5>Steps to add / change a slide</h5>
        <ol>
          <li>Open <strong>Sliders</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> (or <strong>Edit</strong> on an existing slide).</li>
          <li>Fill in the fields (see table below).</li>
          <li>Upload a wide, high-quality photo (landscape orientation).</li>
          <li>Set <strong>Status = Active</strong> and click <strong>Save</strong>.</li>
        </ol>

        <h5 class="mt-3">Fields explained</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th style="width: 22%;">Field</th><th style="width: 48%;">What it does</th><th>Example (demo)</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Title</strong></td><td>Big white heading on the photo</td><td>Welcome to Angelina's Day Care</td></tr>
              <tr><td><strong>Description</strong></td><td>Smaller line of text under the heading</td><td>A warm, safe and inspiring nursery in Colchester</td></tr>
              <tr><td><strong>Link</strong> <span class="badge badge-secondary">optional</span></td><td>Shows a "Learn more" button linking to any page</td><td>/about-us</td></tr>
              <tr><td><strong>Image</strong></td><td>The full-width photo (wide landscape, e.g. 1920 &times; 800 px)</td><td>outdoor-play-area.jpg</td></tr>
              <tr><td><strong>Status</strong></td><td>Must be <span class="badge badge-success">Active</span> to appear on the site. Inactive slides stay stored but hidden.</td><td>Active</td></tr>
            </tbody>
          </table>
        </div>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>The <strong>newest</strong> slide is shown first.</li>
            <li>Only slides with status <strong>Active</strong> are displayed.</li>
            <li>Use bright, wide photos without text baked into the image &mdash; the title/description text is added on top automatically.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 2. ABOUT / AGE GROUPS ===== -->
    <div class="card card-outline card-primary" id="sec-about">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">2</span> About &amp; Age Groups section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Age Group Homepage</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Age Group Homepage</strong></p>

        <h5>What this section controls</h5>

        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Age Group Homepage</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> or <strong>Edit</strong>.</li>
          <li>Enter the age group <strong>Title</strong> (this becomes the tab name).</li>
          <li>Enter the <strong>Long Description</strong> &mdash; the text shown when the tab is clicked.</li>
          <li>Upload a <strong>photo</strong> for the left-hand image collage.</li>
          <li>Set the <strong>SL (serial number)</strong> to control the order, set <strong>Status = Active</strong>, then <strong>Save</strong>.</li>
        </ol>

        <h5 class="mt-3">Fields explained</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th style="width: 22%;">Field</th><th style="width: 48%;">What it does</th><th>Example (demo)</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Title</strong></td><td>Tab button name</td><td>Toddlers</td></tr>
              <tr><td><strong>Image</strong></td><td>One of the three photos on the left</td><td>toddler-room.jpg</td></tr>
              <tr><td><strong>Long Description</strong></td><td>Text shown inside the open tab</td><td>Our Toddler room supports children from 2 to 3 years...</td></tr>
              <tr><td><strong>SL</strong></td><td>Order of the tab (lowest number shows first)</td><td>2</td></tr>
              <tr><td><strong>Status</strong></td><td><span class="badge badge-success">Active</span> = visible on homepage</td><td>Active</td></tr>
            </tbody>
          </table>
        </div>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>The homepage shows <strong>only the first 3 items</strong> (ordered by SL, then oldest first). If you add a 4th, it will not appear &mdash; deactivate the one you want to replace.</li>
            <li>The first item's photo becomes the large left image; the others become the two stacked images.</li>
            <li>The fixed headings ("Best nursery in Colchester", "Angelina's Day Care") and the <em>Arrange a Visit / Enroll Now</em> buttons are part of the design and can only be changed by the developer.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 3. FACILITIES ===== -->
    <div class="card card-outline card-primary" id="sec-facilities">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">3</span> Nursery Facilities section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Settings</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Settings</strong> (Facilities / homepage settings)</p>

        <h5>What this section controls</h5>
        <p>The block titled <em>"Nursery Facilities at Angelina's Day Care"</em>: the small heading, the main heading, the intro paragraph and the photo on the right.</p>


        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Settings</strong> from the sidebar and open the <strong>Facilities / Homepage settings</strong> screen.</li>
          <li>Edit the <strong>Small Title</strong> (small text above the heading).</li>
          <li>Edit the <strong>Long Title</strong> (main heading).</li>
          <li>Edit the <strong>Short Description</strong> (intro paragraph).</li>
          <li>Optionally upload a new <strong>Image</strong> for the right-hand photo.</li>
          <li>Click <strong>Save</strong>.</li>
        </ol>

        <div class="callout callout-danger mb-0">
          <h5><i class="icon fas fa-exclamation-triangle"></i> Important</h5>
          <p class="mb-0">
            The six feature cards in this section (<em>Parking, Creative &amp; Messy Play Zone, Learning &amp; Activity Rooms,
            Secure Access, Family App, Outdoor Play</em>) are <strong>fixed in the page design</strong> and cannot be edited
            from the admin panel. If you need to change the card texts or icons, please contact your developer.
          </p>
        </div>
      </div>
    </div>

    <!-- ===== 4. ROOMS ===== -->
    <div class="card card-outline card-primary" id="sec-rooms">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">4</span> Our Rooms section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Contents &rarr; Room</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Contents</strong> &rarr; <strong>Room</strong></p>

        <h5>What this section controls</h5>



        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Contents</strong> &rarr; <strong>Room</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> (or <strong>Edit</strong> on an existing room).</li>
          <li>Enter the <strong>Short Title</strong> &mdash; the room name shown on the card.</li>
          <li>Enter the <strong>Long Title</strong> &mdash; the one-line description under the name.</li>
          <li>Upload the <strong>Feature Image</strong> (photo shown on the card).</li>
          <li>Click <strong>Save</strong>.</li>
        </ol>

        <h5 class="mt-3">Fields explained</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th style="width: 22%;">Field</th><th style="width: 48%;">What it does</th><th>Example (demo)</th></tr>
            </thead>
            <tbody>
              <tr><td><strong>Short Title</strong></td><td>Room name on the card</td><td>Butterfly Room</td></tr>
              <tr><td><strong>Long Title</strong></td><td>Short text under the name</td><td>A calm, cosy space for our youngest children</td></tr>
              <tr><td><strong>Feature Image</strong></td><td>Card photo (landscape, e.g. 800 &times; 600 px)</td><td>butterfly-room.jpg</td></tr>
            </tbody>
          </table>
        </div>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>Newly added rooms appear <strong>first</strong> in the slider.</li>
            <li>Every room of type "Room" is shown on the homepage &mdash; if you want a room removed from the homepage, delete it (or ask your developer to hide it).</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 5. REVIEWS ===== -->
    <div class="card card-outline card-primary" id="sec-reviews">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">5</span> Parent Reviews section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Client Reviews</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Client Reviews</strong></p>

        <h5>What this section controls</h5>

        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Client Reviews</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> (or <strong>Edit</strong> on an existing review).</li>
          <li>Enter the parent's <strong>Name</strong>.</li>
          <li>Paste or type the <strong>Review</strong> text (keep it 1&ndash;4 sentences; it looks best).</li>
          <li>Set <strong>Status = Active</strong> and <strong>Save</strong>.</li>
        </ol>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>Only reviews with status <strong>Active</strong> are shown.</li>
            <li>The newest review is shown first.</li>
            <li>The heading and intro text on the left side of this block are fixed in the design (developer can change them).</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 6. GALLERY ===== -->
    <div class="card card-outline card-primary" id="sec-gallery">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">6</span> Gallery section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Contents &rarr; Galleries</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Contents</strong> &rarr; <strong>Galleries</strong></p>

        <h5>What this section controls</h5>
        <p>The photo grid <em>"A glimpse of our nursery"</em>. The first 4 photos are visible immediately; visitors click <strong>See more</strong> to reveal more photos (4 at a time).</p>

        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Contents</strong> &rarr; <strong>Galleries</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> to create a new gallery album, or open an existing one.</li>
          <li>Give the album a title and set <strong>Status = Active</strong>.</li>
          <li>Open the album and <strong>upload photos</strong> to it. Every photo you add will appear in the homepage grid.</li>
          <li><strong>Save</strong>.</li>
        </ol>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>Photos from <strong>all active galleries</strong> are combined in the homepage grid, newest first.</li>
            <li>Recommended photo size: 800 &times; 600 px (landscape), under 2 MB each.</li>
            <li>The "See more" button hides itself automatically when there are 4 photos or fewer.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 7. FAQ ===== -->
    <div class="card card-outline card-primary" id="sec-faq">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">7</span> FAQ section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Settings &rarr; FAQ</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Settings</strong> &rarr; <strong>FAQ</strong></p>

        <h5>What this section controls</h5>
        <p>The question &amp; answer accordion on the homepage (and on the FAQ page). Visitors click a question to open the answer.</p>

        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Settings</strong> &rarr; <strong>FAQ</strong> from the sidebar.</li>
          <li>Click <strong>Add New</strong> (or <strong>Edit</strong> on an existing question).</li>
          <li>Type the <strong>Question</strong> (one line, keep it short).</li>
          <li>Type the <strong>Answer</strong> in the text editor.</li>
          <li><strong>Save</strong>.</li>
        </ol>

        <div class="callout callout-warning mb-0">
          <h5><i class="icon fas fa-bolt"></i> Good to know</h5>
          <ul class="mb-0">
            <li>FAQs appear in the order they were created (oldest first). If you need a different order, ask your developer.</li>
            <li>The first question is shown open by default.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ===== 8. CONTACT ===== -->
    <div class="card card-outline card-primary" id="sec-contact">
      <div class="card-header bg-primary">
        <h3 class="card-title"><span class="badge badge-light mr-2">8</span> Contact &amp; Map section</h3>
        <div class="card-tools"><span class="badge badge-light">Menu: Settings &rarr; Company Details</span></div>
      </div>
      <div class="card-body">
        <p><i class="fas fa-location-arrow text-muted mr-1"></i> <strong>Where to go:</strong> Sidebar &rarr; <strong>Settings</strong> &rarr; <strong>Company Details</strong></p>

        <h5>What this section controls</h5>
        <p>The bottom block of the homepage: your address, phone number, email address, the Google map, and the same details used in the website footer.</p>

        <h5>Steps</h5>
        <ol>
          <li>Open <strong>Settings</strong> &rarr; <strong>Company Details</strong> from the sidebar.</li>
          <li>Update <strong>Address 1</strong>, <strong>Phone 1</strong>, <strong>Email 1</strong>.</li>
          <li>Update the <strong>Google Map</strong> embed link if your location changed.</li>
          <li>Click <strong>Save</strong>.</li>
        </ol>

      </div>
    </div>



  </div><!-- /.container-fluid -->
</section>

<style>
  .nav-pills--guide .nav-link { color: #0d6efd; text-align: left; }
  .nav-pills--guide .nav-link:hover { background: #eef4ff; }
  html { scroll-behavior: smooth; }
  #sec-slider, #sec-about, #sec-facilities, #sec-rooms,
  #sec-reviews, #sec-gallery, #sec-faq, #sec-contact, #sec-notes { scroll-margin-top: 70px; }
</style>
@endsection

@section('script')
@endsection