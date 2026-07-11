@extends('admin.layouts.app')
 
@section('panel')
    <div class="card">
        <div class="row text-center justify-content-center llll">
            <!-- <div class="col"> --> 
             @if(parentInMatrix($tree['a']->id, 1))
                  
                      <strong> Parent: <a href="{{ route('admin.users.other.tree', parentInMatrix($tree['a']->id, 1)?->username) }}">
                          {{ parentInMatrix($tree['a']->id, 1)->username }} </a> </strong>
                          ==============
                    
                @endif  
               
               
           
            <br/>
            
            
        </div>

        <div class="row justify-content-center llll text-center">
            <!-- <div class="col"> -->
            <div class="w-1">
                @php echo showSingleUserinTree($tree['a']); @endphp
            </div>
        </div>
        <div class="row justify-content-center llll text-center">
            <!-- <div class="col"> -->
            <div class="w-2">
                @php echo showSingleUserinTree($tree['b']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-2">
                @php echo showSingleUserinTree($tree['c']); @endphp
            </div>
        </div>
        <div class="row justify-content-center llll text-center">
            <!-- <div class="col"> -->
            <div class="w-4">
                @php echo showSingleUserinTree($tree['d']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4">
                @php echo showSingleUserinTree($tree['e']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4">
                @php echo showSingleUserinTree($tree['f']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4">
                @php echo showSingleUserinTree($tree['g']); @endphp
            </div>
            <!-- <div class="col"> -->

        </div>
        {{--
        <div class="row justify-content-center llll text-center">
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['h']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['i']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['j']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['k']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['l']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['m']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['n']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-8">
                @php echo showSingleUserinTree($tree['o']); @endphp
            </div>
        </div>
        --}}
    </div>

    <div class="modal fade user-details-modal-area" id="exampleModalCenter" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('User Details')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-details-modal">
                    <div class="user-details-header ">
                        <div class="thumb"><img src="#" alt="*" class="tree_image w-h-100-p"
                            ></div>
                        <div class="content">
                            <a class="user-name tree_url tree_name" href=""></a>
                            <span class="user-status tree_status"></span>
                            <span class="user-status tree_plan"></span>
                        </div>
                    </div>
                    <div class="user-details-body text-center">

                       
                        <table class="table table-bordered">
                            <tr>
                                <th>&nbsp;</th>
                                <th>@lang('LEFT')</th>
                                <th>@lang('RIGHT')</th>
                            </tr>

                            <tr>
                                <td>@lang('Ranking')</td>
                                <td><span class="lpv"></span></td>
                                <td><span class="rpv"></span></td>
                            </tr>
                            <tr>
                                <td>@lang('PV')</td>
                                <td><span class="lpvp"></span></td>
                                <td><span class="rpvp"></span></td>
                            </tr>
                            
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('script')
    <script>
        "use strict";
        (function ($) {
            $('.showDetails').on('click', function () {
                var modal = $('#exampleModalCenter');

                $('.tree_name').text($(this).data('name'));
                $('.tree_url').attr({"href": $(this).data('treeurl')});
                $('.tree_status').text($(this).data('status'));
                $('.tree_plan').text($(this).data('plan'));
                $('.tree_image').attr({"src": $(this).data('image')});
                $('.user-details-header').removeClass('Paid');
                $('.user-details-header').removeClass('Free');
                $('.user-details-header').addClass($(this).data('status'));
                $('.tree_ref').text($(this).data('refby'));
                $('.lpv').text($(this).data('lpv'));
                $('.rpv').text($(this).data('rpv'));
                $('.lpvp').text($(this).data('lpvp'));
                $('.rpvp').text($(this).data('rpvp'));
                
                $('#exampleModalCenter').modal('show');
            });
        })(jQuery);
    </script>

@endpush
@push('breadcrumb-plugins')
    <form class="form-inline bg--white float-right" action="{{ route('admin.users.other.tree.search') }}" method="GET">
        <div class="input-group flex-fill w-auto">
            <input class="form-control" name="username" type="text" placeholder="@lang('Search by username')">
            <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </form>
@endpush

@push('style')
    <link href="{{ asset('assets/global/css/tree.css') }}" rel="stylesheet">
@endpush
