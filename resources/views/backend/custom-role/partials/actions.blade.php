<div style="display: flex; align-items: center;">
    <form method="get" action="{{ $edit }}" style="margin-right: 10px;">
        @csrf
        <input type="hidden" name="custom_role_id" value="{{ $row->id }}">
        <button style="background-color: transparent; border: none;">
            <i title="Edit Details" class="fa fa-edit" style="font-size:35px;color:blue"></i>
        </button>
    </form>
    &nbsp;
</div>
