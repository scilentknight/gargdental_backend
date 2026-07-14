<div class="d-flex">

    {{-- View --}}
    <form method="post" action="{{ $view }}" style="margin-right: 10px;">
        @csrf
        <input type="hidden" name="id" value="{{ $row->id }}">
        <button type="submit" style="background-color: transparent; border: none;">
            <i title="View Details" class="fa fa-info-circle"
               style="font-size:30px;color:#24a0ed"></i>
        </button>
    </form>

    {{-- Delete --}}
    <button class="delete-customer"
            data-id="{{ $row->id }}"
            style="background-color: transparent; border: none;">
        <i title="Delete Customer" class="fa fa-trash"
           style="font-size:28px;color:red"></i>
    </button>

</div>
