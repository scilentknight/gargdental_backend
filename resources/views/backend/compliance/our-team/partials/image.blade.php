@if($row->team_image)
    <img src="{{ asset('storage/app/public/' .$row->team_image) }}" width="50">
@endif