<div style="display: flex; align-items: center; gap: 10px;">
    <!-- Edit Button -->
    <form method="get" action="{{ route('backend.compliance.our-team.edit', $row->id) }}">
        <button type="submit" style="background: transparent; border: none; cursor: pointer;">
            <i title="Edit Details" class="fa fa-edit" style="font-size: 25px; color: blue;"></i>
        </button>
    </form>

    <!-- Delete Button -->
    <form method="post" action="{{ route('backend.compliance.our-team.destroy', $row->id) }}" 
          onsubmit="return confirm('Are you sure you want to delete this member?');">
        @csrf
        @method('DELETE')
        <button type="submit" style="background: transparent; border: none; cursor: pointer;">
            <i title="Delete" class="fa fa-trash" style="font-size: 25px; color: red;"></i>
        </button>
    </form>
</div>
