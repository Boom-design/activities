<!DOCTYPE html>
<html>
    <head>
        <title>Delete Multiple records with checkbox in Laravel 5</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitterbootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">

    </head>
    <body>
        <div class="container">
            <h3> Delete Multiple records with checkbox in Laravel 5 </h3>
<button style="margin-bottom: 10px" class="btn btn-primary delete_all" data-url="{{ url('myproductsDeleteAll') }}">Delete All Selected</button>
<table class="table table-bordered">
<tr>
<th width="50px"><input type="checkbox" id="master"></th>
<th width="80px">No</th>
<th>Product Name</th>
<th>Product Details</th>
<th width="100px">Action</th>
</tr>
@if($products->count())
@foreach($products as $key => $product)
<tr id="tr_{{$product->id}}">
<td><input type="checkbox" class="sub_chk" data-id="{{$product->id}}">
</td>
<td>{{ ++$key }}</td>
<td>{{ $product->name }}</td>
<td>{{ $product->details }}</td>
<td>
<form method="POST" action="{{ url('myproducts',$product->id) }}" style="display:inline;" class="delete-form">
@method('DELETE')
@csrf
<button type="button" class="btn btn-danger btn-sm delete-btn"
data-id="{{$product->id}}"
data-name="{{ $product->name }}"
data-tr="tr_{{$product->id}}">
Delete
</button>
</form>
</td>
</tr>
@endforeach
@endif
</table>
</div> <!-- container / end -->
</body>

<script type="text/javascript">
$(document).ready(function () {
    console.log('Document ready');

    // Master checkbox - check/uncheck all
    $('#master').on('click', function(e) {
        console.log('Master clicked');
        var isChecked = $(this).prop('checked');
        $(".sub_chk").prop('checked', isChecked);
    });

    // Delete All Button
    $('.delete_all').on('click', function(e) {
        e.preventDefault();
        console.log('Delete all clicked');
        
        var allVals = [];
        $(".sub_chk:checked").each(function() {
            allVals.push($(this).attr('data-id'));
        });
        
        console.log('Selected IDs:', allVals);
        
        if(allVals.length <= 0) {
            Swal.fire('Warning', 'Please select at least one product to delete.', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'Delete Multiple Products?',
            text: 'Are you sure you want to delete ' + allVals.length + ' selected product(s)?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Delete All',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                var join_selected_values = allVals.join(",");
                console.log('Sending delete request:', join_selected_values);
                
                $.ajax({
                    url: '{{ url("myproductsDeleteAll") }}',
                    type: 'POST',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    data: {ids: join_selected_values, _method: 'DELETE'},
                    success: function (data) {
                        console.log('Delete success:', data);
                        $(".sub_chk:checked").each(function() {
                            $(this).parents("tr").slideUp("slow", function() {
                                $(this).remove();
                            });
                        });
                        Swal.fire('Success!', 'Products deleted successfully!', 'success');
                    },
                    error: function (data) {
                        console.log('Delete error:', data);
                        Swal.fire('Error!', 'Failed to delete products', 'error');
                    }
                });
            }
        });
    });

    // Individual Delete Button
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        console.log('Delete button clicked');
        
        var productId = $(this).data('id');
        var productName = $(this).data('name');
        var trId = $(this).data('tr');

        Swal.fire({
            title: 'Delete Product?',
            text: 'Are you sure you want to delete "' + productName + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log('Deleting product:', productId);
                
                $.ajax({
                    url: '{{ url("myproducts") }}/' + productId,
                    type: 'DELETE',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function (data) {
                        console.log('Product deleted:', data);
                        $('#' + trId).slideUp("slow", function() {
                            $(this).remove();
                        });
                        Swal.fire('Success!', 'Product deleted successfully!', 'success');
                    },
                    error: function (data) {
                        console.log('Delete error:', data);
                        Swal.fire('Error!', 'Failed to delete product', 'error');
                    }
                });
            }
        });
    });
});
</script>





        </div>
    </body>
</html>