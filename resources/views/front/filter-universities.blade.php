<div class="card mb-2">
  <div id="headingOne" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
    <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseOne"
        aria-expanded="true" aria-controls="collapseOne"
        class="d-block position-relative text-dark collapsible-link py-2">Institute Type</a></h6>
  </div>
  <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample" class="collapse show">
    <div class="scrlbar">
      <div class="card-body pl-4 pr-4 pb-2">
        <ul class="no-ul-list mb-3">
          @foreach($instTYpe as $inst)
          <li>
            <input id="inst{{ $inst->getInstType->id }}" class="checkbox-custom" name="institute_type" type="checkbox"
              onclick="<?php echo  session()->get('FilterInstituteType')==$inst->getInstType->id ? "
              removeFilter('FilterInstituteType')":"ApplyInstTypeFilter('".$inst->getInstType->slug."')" ?>" {{
            session()->get('FilterInstituteType')==$inst->getInstType->id?'checked':'' }} >
            <label for="inst{{ $inst->getInstType->id }}" class="checkbox-custom-label">{{ $inst->getInstType->type
              }}</label>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="card mb-2">
  <div id="headingTwo" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
    <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseTwo"
        aria-expanded="true" aria-controls="collapseTwo"
        class="d-block position-relative text-dark collapsible-link py-2">State</a></h6>
  </div>
  <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample" class="collapse show">
    <div class="scrlbar">
      <div class="card-body pl-4 pr-4 pb-2">
        <ul class="no-ul-list mb-3">
          @foreach($states as $row)
          <li>
            <input id="state{{ $row->state_slug }}" class="checkbox-custom" name="state_filter" type="checkbox"
              onclick="<?php echo session()->get('FilterState')==$row->state_slug ? "
              removeFilter('FilterState')":"ApplyStateFilter('".$row->state_slug."')" ?>" onclick="ApplyStateFilter('{{
            $row->state_slug }}')" {{ session()->get('FilterState')==$row->state_slug?'checked':'' }}>
            <label for="state{{ $row->state_slug }}" class="checkbox-custom-label">{{ $row->state }}</label>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="card mb-2">
  <div id="headingThree" class="card-header bg-white shadow-sm border-0 pt-2 pb-2 pl-4 pr-4">
    <h6 class="mb-0 accordion_title size-xs"><a href="#" data-toggle="collapse" data-target="#collapseThree"
        aria-expanded="true" aria-controls="collapseThree"
        class="d-block position-relative text-dark collapsible-link py-2">City</a></h6>
  </div>
  <div id="collapseThree" aria-labelledby="headingThree" data-parent="#accordionExample" class="collapse show">
    <div class="scrlbar">
      <div class="card-body pl-4 pr-4 pb-2">
        <ul class="no-ul-list mb-3">
          @foreach($cities as $row)
          <li>
            <input id="city{{ $row->city_slug }}" class="checkbox-custom" name="city_filter" type="checkbox"
              onclick="<?php echo session()->get('FilterCity')==$row->city_slug ? "
              removeFilter('FilterCity')":"ApplyCityFilter('".$row->city_slug."')" ?>" onclick="ApplyStateFilter('{{
            $row->city_slug }}')" {{ session()->get('FilterCity')==$row->city_slug?'checked':'' }}>
            <label for="city{{ $row->city_slug }}" class="checkbox-custom-label">{{ $row->city }}</label>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>