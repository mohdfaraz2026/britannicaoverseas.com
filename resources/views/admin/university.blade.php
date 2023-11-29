@extends('admin.layouts.main')
@push('title')
  <title>{{ $page_title }}</title>
@endpush
@section('main-section')
  <div class="page-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">{{ $page_title }}</h4>

            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ url('/admin/') }}"><i class="mdi mdi-home-outline"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $page_title }}</li>
              </ol>
            </div>

          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <!-- NOTIFICATION FIELD START -->
          <x-ResultNotificationField></x-ResultNotificationField>
          <!-- NOTIFICATION FIELD END -->
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">
                {{ $title }} Record
                <span style="float:right;">
                  <button class="btn btn-xs btn-info tglBtn hide-this">+</button>
                  <button class="btn btn-xs btn-info tglBtn">-</button>
                </span>
              </h4>
            </div>
            <div class="card-body {{ $ft == 'edit' ? '' : 'hide-thi' }}" id="tblCDiv">
              <!-- IMPORT FORM START -->
              <x-ImportForm :pageRoute="$page_route" fileName="university"></x-ImportForm>
              <hr>
              <!-- IMPORT FORM END -->
              <form action="{{ $url }}" class="needs-validation" method="post" enctype="multipart/form-data"
                novalidate>
                @csrf
                <div class="row">
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="text" label="Name" name="name" id="name" :ft="$ft"
                      :sd="$sd" required="required">
                    </x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-SelectField label="Destination" name="destination_id" id="destination_id" savev="id"
                      showv="destination_name" :list="$destinations" :ft="$ft" :sd="$sd" required="required">
                    </x-SelectField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3 hide-this">
                    <x-InputField type="text" label="Country" name="country" id="country" :ft="$ft"
                      :sd="$sd">
                    </x-InputField>
                  </div>
                  <!-- <div class="col-md-3 col-sm-12 mb-3">
                                                                <x-SelectField label="Country" name="country" id="country" savev="nicename" showv="nicename" :list="$countries" :ft="$ft" :sd="$sd" required="required"></x-SelectField>
                                                              </div> -->
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-DatalistField type="text" label="State" name="state" id="state" savev="nicename"
                      showv="state_name" :list="$states" :ft="$ft" :sd="$sd"></x-DatalistField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="text" label="City" name="city" id="city" :ft="$ft"
                      :sd="$sd"></x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="text" label="Address" name="address" id="address" :ft="$ft"
                      :sd="$sd">
                    </x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-SelectField label="Institute Type" name="institute_type_id" id="institute_type_id" savev="id"
                      showv="type" :list="$instType" :ft="$ft" :sd="$sd"></x-SelectField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="text" label="Founded" name="founded" id="founded" :ft="$ft"
                      :sd="$sd">
                    </x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="number" label="University Rank" name="university_rank" id="university_rank"
                      :ft="$ft" :sd="$sd"></x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="number" label="QS Rank" name="qs_rank" id="qs_rank" :ft="$ft"
                      :sd="$sd">
                    </x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="number" label="US World Rank" name="us_world_rank" id="us_world_rank"
                      :ft="$ft" :sd="$sd"></x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="file" label="Logo" name="logo" id="logo" :ft="$ft"
                      :sd="$sd"></x-InputField>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <x-InputField type="file" label="Banner" name="banner" id="banner" :ft="$ft"
                      :sd="$sd"></x-InputField>
                  </div>
                </div>
                <hr>

                <!--  SEO INPUT FIELD COMPONENT START -->
                <x-SeoField :ft="$ft" :sd="$sd"></x-SeoField>
                <!--  SEO INPUT FIELD COMPONENT END  -->

                @if ($ft == 'add')
                  <button type="reset" class="btn btn-sm btn-warning  mr-1"><i class="ti-trash"></i> Reset</button>
                @endif
                @if ($ft == 'edit')
                  <a href="{{ aurl($page_route) }}" class="btn btn-sm btn-info "><i class="ti-trash"></i> Cancel</a>
                @endif
                <button class="btn btn-sm btn-primary" type="submit">Submit</button>
              </form>
            </div>
          </div>
          <div class="card">
            <div class="card-body" id="tblCDiv">
              <form class="needs-validation" method="get" enctype="multipart/form-data" novalidate>

                <div class="row">
                  <div class="col-md-6 col-sm-12 mb-3">
                    <div class="form-group">
                      <label>Search University by Name, City, State</label>
                      <input name="search" id="search" type="text" class="form-control"
                        placeholder="Search University by Name, City, State" value="{{ $_GET['search'] ?? '' }}"
                        required>
                      <span class="text-danger" id="search-err">
                        @error('search')
                          {{ $message }}
                        @enderror
                      </span>
                    </div>
                  </div>
                  <div class="col-md-3 col-sm-12 mb-3">
                    <button class="btn btn-sm btn-primary setBtn" type="submit">Search</button>
                    <a href="{{ aurl('university') }}" class="btn btn-sm btn-warning setBtn"><i class="ti-trash"></i>
                      Reset</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- end card -->
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">
                {{ $page_title }} List
                <span style="float:right;" class="hide-thi">
                  <a href="{{ aurl($page_route . '/export/') }}" class="btn btn-xs btn-success">Export</a>
                </span>
              </h4>
            </div>
            <div class="card-body">
              <table id="datatabl" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                  <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <th>Destination</th>
                    <th>Address</th>
                    <th>Other detail</th>
                    <th>Logo</th>
                    <th>Banner</th>
                    <th>Permission</th>
                    <th>SEO</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($rows as $row)
                    <tr id="row{{ $row->id }}">
                      <td>{{ $i }}</td>
                      <td>{{ $row->name }}</td>
                      <td>{{ $row->getDestination->destination_name ?? 'N/A' }}</td>
                      <td>
                        {{ $row->address }} <br>
                        {{ $row->city }} <br>
                        {{ $row->state }} <br>
                        {{ $row->country }} <br>
                      </td>
                      <td>
                        Founded : {{ $row->founded }} <br>
                        University Rank : {{ $row->university_rank }} <br>
                        QS Rank : {{ $row->qs_rank }} <br>
                        US World Rank : {{ $row->us_world_rank }} <br>
                        Inst Type : {{ $row->getInstType->type ?? 'N/A' }} <br>
                      </td>
                      <td>
                        @if ($row->logo_path != null)
                          <img src="{{ asset($row->logo_path) }}" alt="" height="80" width="80">
                        @else
                          N/A
                        @endif
                      <td>
                        @if ($row->banner_path != null)
                          <img src="{{ asset($row->banner_path) }}" alt="" height="80" width="80">
                        @else
                          N/A
                        @endif
                      </td>
                      <td id="statustd{{ $row->id }}">
                        <table class="table-sm ">
                          <tbody>
                            <tr>
                              <td>Status</td>
                              <td>
                                <span id="astatus{{ $row->id }}"
                                  class="badge bg-success {{ $row->status == 1 ? '' : 'hide-this' }}"
                                  onclick="changeStatus('{{ $row->id }}','status','0')">Active</span>
                                <span id="istatus{{ $row->id }}"
                                  class="badge bg-danger {{ $row->status == 0 ? '' : 'hide-this' }}"
                                  onclick="changeStatus('{{ $row->id }}','status','1')">Inactive</span>
                              </td>
                            </tr>
                            <tr>
                              <td>Home View</td>
                              <td>
                                <span id="ahome_view{{ $row->id }}"
                                  class="badge bg-success {{ $row->home_view == 1 ? '' : 'hide-this' }}"
                                  onclick="changeStatus('{{ $row->id }}','home_view','0')">Active</span>
                                <span id="ihome_view{{ $row->id }}"
                                  class="badge bg-danger {{ $row->home_view == 0 ? '' : 'hide-this' }}"
                                  onclick="changeStatus('{{ $row->id }}','home_view','1')">Inactive</span>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                      <td>
                        @if ($row->meta_title != null)
                          <button type="button" class="btn btn-xs btn-outline-info waves-effect waves-light"
                            data-bs-toggle="modal"
                            data-bs-target="#SeoModalScrollable{{ $row->id }}">View</button>
                          <div class="modal fade" id="SeoModalScrollable{{ $row->id }}" tabindex="-1"
                            role="dialog" aria-labelledby="SeoModalScrollableTitle{{ $row->id }}"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="SeoModalScrollableTitle{{ $row->id }}">
                                    SEO
                                  </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  {!! $row->meta_title !!} <br>
                                  {!! $row->meta_keyword !!} <br>
                                  {!! $row->meta_description !!} <br>
                                  {!! $row->page_content !!} <br>
                                  {!! $row->seo_rating !!}
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>
                        @else
                          Null
                        @endif
                      </td>
                      <td>
                        <a title="Profile" href="{{ aurl('university-overview/' . $row->id) }}"
                          class="waves-effect waves-light btn btn-xs btn-outline btn-success">
                          <i class="fa fa-eye" aria-hidden="true"></i>
                        </a>
                        <a href="javascript:void()" onclick="DeleteAjax('{{ $row->id }}')"
                          class="waves-effect waves-light btn btn-xs btn-outline btn-danger">
                          <i class="fa fa-trash" aria-hidden="true"></i>
                        </a>
                        <a href="{{ url('admin/' . $page_route . '/update/' . $row->id) }}"
                          class="waves-effect waves-light btn btn-xs btn-outline btn-info">
                          <i class="fa fa-edit" aria-hidden="true"></i>
                        </a>
                      </td>
                    </tr>
                    @php
                      $i++;
                    @endphp
                  @endforeach
                </tbody>
              </table>
              {!! $rows->links('pagination::bootstrap-5') !!}
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Bulk Update</h4>
            </div>
            <div class="card-body" id="tblCDiv">
              <form method="post" action="{{ url('admin/' . $page_route . '/bulk-update-import') }}" id="import_csv"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="form-group col-md-4 mb-3">
                    <label>Select Excel File</label>
                    <input type="file" name="file" id="file" required class="form-control mb-2 mr-sm-2" />
                  </div>
                  <div class="form-group col-md-4 mb-3">
                    <label>&nbsp;&nbsp;</label>
                    <button style="margin-top:28px" type="submit" name="import_csv" class="btn btn-sm btn-info"
                      id="import_csv_btn">Import</button>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    function changeStatus(id, col, val) {
      //alert(id);
      var tbl = 'universities';
      $.ajax({
        url: "{{ url('common/update-field') }}",
        method: "GET",
        data: {
          id: id,
          tbl: tbl,
          col: col,
          val: val
        },
        success: function(data) {
          if (data == '1') {
            //alert('status changed of ' + id + ' to ' + val);
            if (val == '1') {
              $('#a' + col + id).toggle();
              $('#i' + col + id).toggle();
            }
            if (val == '0') {
              $('#a' + col + id).toggle();
              $('#i' + col + id).toggle();
            }
          }
        }
      });
    }

    $(document).ready(function() {
      $('#destination_id').on('change', function(event) {
        var destination_id = $('#destination_id').val();
        //alert(destination_id);
        $.ajax({
          url: "{{ url('common/get-country-by-destination') }}",
          method: "GET",
          data: {
            destination_id: destination_id
          },
          success: function(result) {
            //alert(result);
            $('#country').val(result);
          }
        })
      });
      $('#course_category_id').on('change', function(event) {
        var course_category_id = $('#course_category_id').val();
        $.ajax({
          url: "{{ aurl('course-specialization/get-by-category') }}",
          method: "GET",
          data: {
            course_category_id: course_category_id
          },
          success: function(result) {
            $('#specialization_id').html(result);
          }
        })
      });
    });

    function DeleteAjax(id) {
      //alert(id);
      var cd = confirm("Are you sure ?");
      if (cd == true) {
        $.ajax({
          url: "{{ url('admin/' . $page_route . '/delete') }}" + "/" + id,
          success: function(data) {
            if (data == '1') {
              var h = 'Success';
              var msg = 'Record deleted successfully';
              var type = 'success';
              $('#row' + id).remove();
              $('#toastMsg').text(msg);
              $('#liveToast').show();
              showToastr(h, msg, type);
            }
          }
        });
      }
    }

    CKEDITOR.replace("description");
  </script>
@endsection
