<h3>Add customers</h3>
<form action="{{ route('customerrs.update', $dataeditcustomerr->customer_id) }}" method="POST">
{{ csrf_field() }}
@method('PUT')
<label>Nama:</label>
<input type="text" name="name" value="{{$dataeditcustomerr->name}}" required>
<br>
<label>Phone:</label>
<input type="text" name="phone" value="{{$dataeditcustomerr->phone}}" required>
<br>
<label>Address:</label>
<textarea name="address">{{$dataeditcustomerr->address}}</textarea>
<br>
<button type="submit">Update</button>
</form