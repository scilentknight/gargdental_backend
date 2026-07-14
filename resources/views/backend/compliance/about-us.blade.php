@extends('backend.layout.master')
@section('content')
<style>
    .ck-editor__editable {
        min-height: 300px !important;
    }
</style>

<section class="section register min-vh-80 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-6 d-flex flex-column align-items-center justify-content-center">
                <div class="card mb-6">
                    <div class="card-body">
                        <h5 class="card-title text-center">Add About Us</h5>

                        <form class="row g-3" method="post" action="{{ route('backend.compliance.about-us-page-store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="col-md-4">
                                <label class="form-label">Introduction Video</label>
                                <input type="hidden" name="old_introduction_video" value="{{ $about['introduction_video']->value ?? '' }}">
                                <input type="file" class="form-control" name="introduction_video">
                                @if (!empty($introVideoUrl))
                                    <video width="100%" controls>
                                        <source src="{{ $introVideoUrl }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" placeholder="Write Title here..." name="about_us_title" value="{{ $about['about_us_title']->value ?? '' }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Youtube Video Link</label>
                                <input class="form-control" placeholder="https://" name="youtube_video" value="{{ $about['youtube_video']->value ?? '' }}">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">About Us</label>
                                <textarea class="form-control ckeditor" placeholder="Write description here..." name="about_us_page">{!! $about['about_us']->value ?? '' !!}</textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Our Story Title</label>
                                <input class="form-control" placeholder="Title" name="story_title" value="{{ $about['story_title']->value ?? '' }}">
                            </div>

                            <div id="stories-wrapper" class="row mt-4">
                                @if(isset($stories) && count($stories) > 0)
                                    @foreach($stories as $index => $story)
                                        <div class="story-item row border rounded p-3 mb-3" data-index="{{ $index }}">
                                            <div class="col-md-4">
                                                <label class="form-label">Story Image</label>
                                                <input type="hidden" name="stories[{{ $index }}][old_image]" value="{{ $story['image'] ?? '' }}">
                                                <input type="file" class="form-control mb-4" name="stories[{{ $index }}][image]">
                                                @if(!empty($story['image_url']))
                                                    <img src="{{ $story['image_url'] }}" alt="Story Image" width="50%">
                                                @endif
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Story Name</label>
                                                <input class="form-control" placeholder="Name" name="stories[{{ $index }}][name]" value="{{ $story['name'] ?? '' }}">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Story Designation</label>
                                                <input class="form-control" placeholder="CEO" name="stories[{{ $index }}][designation]" value="{{ $story['designation'] ?? '' }}">
                                            </div>

                                            <div class="col-md-12 mt-3">
                                                <label class="form-label">Story Description</label>
                                                <textarea class="form-control ckeditor" placeholder="Write description here..." name="stories[{{ $index }}][description]">{!! $story['description'] ?? '' !!}</textarea>
                                            </div>

                                            <div class="col-md-12 text-end mt-2">
                                                <button type="button" class="btn btn-danger btn-sm remove-story" data-index="{{ $index }}">Delete</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="col-md-12 text-end">
                                <button type="button" class="btn btn-sm btn-primary" id="add-story">+ Add More Story</button>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-success">Submit About Us Details</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
let editorInstances = {};
let storyIndex = {{ isset($stories) ? count($stories) : 0 }};

// Initialize only dynamically added textareas
function initializeDynamicCkeditor(textarea) {
    if (!textarea.id) {
        textarea.id = `ckeditor_${Math.random().toString(36).substring(2, 9)}`;
    }
    if (!editorInstances[textarea.id]) {
        ClassicEditor.create(textarea)
            .then(editor => { editorInstances[textarea.id] = editor; })
            .catch(error => console.error(error));
    }
}

// Initialize CKEditor only for dynamically added textareas
document.getElementById('add-story').addEventListener('click', function () {
    let wrapper = document.getElementById('stories-wrapper');
    let html = `
        <div class="story-item row border rounded p-3 mb-3" data-index="${storyIndex}">
            <div class="col-md-4">
                <label class="form-label">Story Image</label>
                <input type="file" class="form-control" name="stories[${storyIndex}][image]">
            </div>
            <div class="col-md-4">
                <label class="form-label">Story Name</label>
                <input class="form-control" placeholder="Name" name="stories[${storyIndex}][name]">
            </div>
            <div class="col-md-4">
                <label class="form-label">Story Designation</label>
                <input class="form-control" placeholder="CEO" name="stories[${storyIndex}][designation]">
            </div>
            <div class="col-md-12 mt-3">
                <label class="form-label">Story Description</label>
                <textarea class="form-control dynamic-ckeditor" placeholder="Write description here..." name="stories[${storyIndex}][description]"></textarea>
            </div>
            <div class="col-md-12 text-end mt-2">
                <button type="button" class="btn btn-danger btn-sm remove-story" data-index="${storyIndex}">Delete</button>
            </div>
        </div>
    `;
    wrapper.insertAdjacentHTML('beforeend', html);

    // Initialize CKEditor only for the new textarea
    let newTextarea = wrapper.querySelector(`textarea[name="stories[${storyIndex}][description]"]`);
    initializeDynamicCkeditor(newTextarea);

    storyIndex++;
});


document.getElementById('stories-wrapper').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-story')) {
        if (!confirm("Are you sure you want to delete this story?")) return;

        let storyItem = e.target.closest('.story-item');
        let index = e.target.dataset.index;
        
        // Send AJAX request to delete from DB
        fetch(`/admin/compliance/about-us/story/delete/${index}`, {
            method: 'DELETE',
            headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/json'
            },
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if (data.success) {
                // Destroy CKEditor instance if exists
                let textarea = storyItem.querySelector('textarea.dynamic-ckeditor');
                if (textarea && textarea.id && editorInstances[textarea.id]) {
                    editorInstances[textarea.id].destroy().then(() => {
                        delete editorInstances[textarea.id];
                    });
                }
                storyItem.remove();
            } else {
                alert('Failed to delete story.');
            }
        })
        .catch(error => {
            console.error(error);
            alert('Error deleting story.');
        });
    }
});

</script>
@endsection
