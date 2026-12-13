@extends('admin.master')

@section('content')
<section class="content pt-3">
  <div class="container-fluid">
    <div class="row justify-content-md-center">
      <div class="col-md-12">

        @if(session('success'))
          <div class="alert alert-success pt-3 mb-3">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger mb-3">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="card card-secondary">
          <div class="card-header">
            <h3 class="card-title">Nursery Facilities Section</h3>
          </div>

          <form action="{{ route('admin.facilities') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">

              <div class="form-group">
                <label>Small heading (short_title)</label>
                <input type="text" name="short_title" class="form-control"
                       value="{{ old('short_title', $facilities->short_title) }}"
                       placeholder="Nursery Facilities">
              </div>

              <div class="form-group">
                <label>Main heading (long_title)</label>
                <input type="text" name="long_title" class="form-control"
                       value="{{ old('long_title', $facilities->long_title) }}"
                       placeholder="Nursery Facilities at Angelinas Day Care">
              </div>

              <div class="form-group">
                <label>Intro paragraph (short_description)</label>
                <textarea name="short_description" class="form-control" rows="2"
                          placeholder="Here's a snapshot of some of the facilities and services we offer.">{{ old('short_description', $facilities->short_description) }}</textarea>
              </div>

              <div class="form-group">
                <label>Section image</label>
                @if ($facilities->meta_image)
                  <div class="mb-2">
                    <img src="{{ asset('images/meta_image/' . $facilities->meta_image) }}"
                         alt="Current image" style="max-height:120px;" class="img-thumbnail mb-2 d-block">
                  </div>
                @endif
                <input type="file" name="meta_image" accept=".jpg,.jpeg,.png,.webp,.gif"
                       class="form-control @error('meta_image') is-invalid @enderror">
                @error('meta_image')
                  <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Shown on the right side of the Facilities section (jpg/png/webp, max 2 MB).</small>
              </div>

              <hr>

              <div class="form-group">
                <label>Feature cards</label>
                <div id="features-rows"></div>
                <button type="button" class="btn btn-sm btn-secondary mt-2" id="addFeatureRow">
                  <i class="fas fa-plus"></i> Add feature
                </button>
                <small class="form-text text-muted d-block mt-1">
                  Icon: enter a Bootstrap Icon class (e.g. <code>bi bi-tree-fill</code>) or an emoji (e.g. 🚗).
                </small>
              </div>

            </div>

            <div class="card-footer">
              <button type="submit" class="btn btn-secondary">Update</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection


@section('script')
<script>
  $(function () {
    let rowIndex = 0;

    const esc = v => String(v == null ? '' : v)
        .replace(/&/g, '&amp;').replace(/"/g, '&quot;')
        .replace(/</g, '&lt;').replace(/>/g, '&gt;');

    // Curated icon list — value is the Bootstrap Icons class
    const ICON_GROUPS = [
      {
        label: 'Play & Creativity',
        icons: [
          ['bi bi-palette-fill',       'Painting / Art'],
          ['bi bi-brush-fill',         'Brush / Craft'],
          ['bi bi-puzzle-fill',        'Puzzle / Play'],
          ['bi bi-music-note-beamed',  'Music'],
          ['bi bi-dice-5-fill',        'Games'],
          ['bi bi-balloon-heart-fill', 'Fun / Party'],
        ]
      },
      {
        label: 'Learning',
        icons: [
          ['bi bi-book-fill',          'Books / Reading'],
          ['bi bi-lightbulb-fill',     'Ideas / Learning'],
          ['bi bi-mortarboard-fill',   'Education'],
          ['bi bi-pencil-fill',        'Writing'],
          ['bi bi-calculator-fill',    'Numbers'],
        ]
      },
      {
        label: 'Care & Safety',
        icons: [
          ['bi bi-shield-lock-fill',   'Secure access'],
          ['bi bi-heart-fill',         'Care / Love'],
          ['bi bi-person-heart',       'Childcare'],
          ['bi bi-people-fill',        'Staff / People'],
          ['bi bi-house-heart-fill',   'Home-like care'],
          ['bi bi-hand-thumbs-up-fill','Happy / Approved'],
          ['bi bi-egg-fried',          'Meals / Food'],
          ['bi bi-cup-straw',          'Drinks / Snacks'],
        ]
      },
      {
        label: 'Outdoors',
        icons: [
          ['bi bi-tree-fill',          'Outdoor play'],
          ['bi bi-flower1',            'Nature'],
          ['bi bi-sun-fill',           'Sunny / Garden'],
          ['bi bi-cloud-sun-fill',     'Weather'],
        ]
      },
      {
        label: 'Facilities & Contact',
        icons: [
          ['bi bi-car-front-fill',     'Parking / Drop-off'],
          ['bi bi-p-square-fill',      'Parking'],
          ['bi bi-phone-fill',         'Phone'],
          ['bi bi-camera-fill',        'Photos'],
          ['bi bi-chat-dots-fill',     'Messaging'],
          ['bi bi-envelope-fill',      'Email'],
          ['bi bi-clock-fill',         'Opening hours'],
          ['bi bi-basket3-fill',       'Supplies / Baskets'],
          ['bi bi-droplet-fill',       'Water / Splash'],
        ]
      }
    ];

    function iconSelect(name, selected) {
      let html = `<select name="${name}" class="form-control" style="max-width:200px">`;
      html += `<option value="">— no icon —</option>`;

      let found = !selected; // empty selection is always "found"

      ICON_GROUPS.forEach(group => {
        html += `<optgroup label="${esc(group.label)}">`;
        group.icons.forEach(([value, label]) => {
          const isSel = value === selected;
          if (isSel) found = true;
          html += `<option value="${esc(value)}"${isSel ? ' selected' : ''}>${esc(label)}</option>`;
        });
        html += `</optgroup>`;
      });

      // Keep a previously saved value that isn't in the list (e.g. an emoji)
      if (!found && selected) {
        html += `<optgroup label="Saved"><option value="${esc(selected)}" selected>${esc(selected)}</option></optgroup>`;
      }

      html += `</select>`;
      return html;
    }

    function featureRow(data = {}) {
      const i = rowIndex++;
      return `
        <div class="input-group mb-2 feature-row">
          ${iconSelect(`features[${i}][icon]`, data.icon)}
          <input type="text" name="features[${i}][title]" class="form-control" style="max-width:220px"
                 placeholder="Title" value="${esc(data.title)}">
          <input type="text" name="features[${i}][text]" class="form-control"
                 placeholder="Short description" value="${esc(data.text)}">
          <div class="input-group-append">
            <button type="button" class="btn btn-danger remove-row" title="Remove">
              <i class="fas fa-trash"></i>
            </button>
          </div>
        </div>`;
    }

    // Seed with saved features (or old() input after validation error)
    const saved = @json(old('features', $features));
    saved.forEach(f => $('#features-rows').append(featureRow(f)));

    $('#addFeatureRow').on('click', function () {
      $('#features-rows').append(featureRow());
    });

    $('#features-rows').on('click', '.remove-row', function () {
      $(this).closest('.feature-row').remove();
    });
  });
</script>
@endsection