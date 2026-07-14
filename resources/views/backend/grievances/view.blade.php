@extends('backend.layout.master')
@section('content')

<section class="section profile">
    <div class="container">
      <div class="row justify-content-center">

        <div class="col-xl-6">

          <div class="card mb-6">
            <div class="card-body pt-3">
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <h5 class="card-title">Grievance Details</h5>
                </div>

                  <div class="row">
                    <div class="col-lg-6 col-md-6 label ">Full Name</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->full_name }}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">Email</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->email }}</div>
                  </div>
                  
                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">Phone</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->phone }}</div>
                  </div>

                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">City</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->city }}</div>
                  </div>
                  
                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">Remarks</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->remarks }}</div>
                  </div>
                  
                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">Attachment</div>
                    <div class="col-lg-6 col-md-6">
                      @php
                        // Ensure document is an array
                        $documents = is_array($grievance->document) ? $grievance->document : json_decode($grievance->document, true);
                      @endphp

                      @if(!empty($documents))
                        @foreach($documents as $doc)
                          <img src="{{ asset('storage/app/public/' . $doc) }}" class="img-fluid mb-2" style="width: 50%;">
                        @endforeach
                      @else
                        <p>No attachments available.</p>
                      @endif
                    </div>
                  </div>
                                    
                  <div class="row">
                    <div class="col-lg-6 col-md-6 label">Date</div>
                    <div class="col-lg-6 col-md-6">{{ $grievance->created_at }}</div>
                  </div>
                  
                    <div class="text-center">
                    <form method="GET" action="{{ route('backend.grievances.index') }}">
                        <div class="text-center">
                        <button type="submit" class="btn btn-secondary">Back </button>
                        </div>
                    </form>
                    </div>

                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
    </div>
    </section>


@endsection
