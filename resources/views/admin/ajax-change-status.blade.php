@switch($action)

	@case('activate')

	   @if($mode=='product_best_seller')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','deactivate',{{ $rowId }})" class="btn btn-success">Remove from Best Seller</a>
       @elseif($mode=='stock')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','deactivate',{{ $rowId }})" class="btn btn-success">Stock</a>
       @elseif($mode=='gifting')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','deactivate',{{ $rowId }})" class="btn btn-success">Remove from gifting</a>
       @elseif($mode=='product_newly_launched')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','deactivate',{{ $rowId }})" class="btn btn-success">Remove from Newly Launched</a>
	   @else
            <label style="cursor:pointer" onclick="changeStatus('{{$mode}}','deactivate',{{ $rowId }})" class="badge badge-success">Active</label>
	   @endif
           
	@break

	@case('deactivate')

	   @if($mode=='product_best_seller')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','activate',{{ $rowId }})" class="btn btn-dark">Mark as Best Seller</a>
       @elseif($mode=='stock')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','activate',{{ $rowId }})" class="btn btn-dark">Out of Stock</a>
       @elseif($mode=='gifting')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','activate',{{ $rowId }})" class="btn btn-dark">Mark as Gifting</a>
       @elseif($mode=='product_newly_launched')
            <a style="cursor:pointer;padding: 5px;font-size: 11px;margin-top: 10px;" onclick="changeStatus('{{$mode}}','activate',{{ $rowId }})" class="btn btn-dark">Mark as Newly Launched</a>
	   @else
            <label style="cursor:pointer" onclick="changeStatus('{{$mode}}','activate',{{ $rowId }})" class="badge badge-danger">Inactive</label>
	   @endif
           
	@break

@endswitch