@extends($activeTemplate.'layouts.master')

@push('style')
    <link href="{{asset('assets/global/css/tree.css')}}" rel="stylesheet">
@endpush
@section('content')
@include($activeTemplate.'layouts.breadcrumb')

    <div class="card custom--card">
        <div class="row text-center justify-content-center llll">
            <!-- <div class="col"> -->
            <div class="w-1">
                @php echo showSingleUserinTree($tree['a']); @endphp
            </div>
        </div>
        <div class="row text-center justify-content-center llll">
            <!-- <div class="col"> -->
            <div class="w-2"> 
                @php echo showSingleUserinTree($tree['b']); @endphp
            </div>
            <!-- <div class="col">  -->
            <div class="w-2 "> 
                @php echo showSingleUserinTree($tree['c']); @endphp
            </div>
        </div>
        <div class="row text-center justify-content-center llll">
            <!-- <div class="col"> -->
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['d']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['e']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['f']); @endphp
            </div>
            <!-- <div class="col"> -->
            <div class="w-4 ">
                @php echo showSingleUserinTree($tree['g']); @endphp
            </div>
            <!-- <div class="col"> -->

        </div>
        <div class="row text-center justify-content-center llll">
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
    </div>

@push('modal')
<div class="modal fade user-details-modal-area" id="exampleModalCenter" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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

                            <tr class="check_tree">
                                
                            </tr>
                            
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endpush



@endsection
 
@push('script')
    <script>
        "use strict";
        (function ($) {
            $('.showDetails').on('click', function () {
                var modal = $('#exampleModalCenter');
                let left = $(this).data('left');
                let right = $(this).data('right');
                let Id = $(this).data('id');
                
                var set1, set2 = 0;
                var url, url1, url2;


                if (!left && !right) {
                   url1 = "<td>Register</td><td><a href='{{route('user.showUserForm', [':id','left'])}}'>Left</a></td>"
                   url2 = "<td><a href='{{route('user.showUserForm', [':id','right'])}}'>Right</a></td>";

                    url1 = url1.replace(':id', Id);
                    url2 = url2.replace(':id', Id);
                    url = url1 + url2;
                    $('.check_tree').html(url);

                }else if (!left) {
                    set1 = 1;
                   //alert(left);
                   var url = "<td>Register</td><td><a href='{{route('user.showUserForm', [':id','left'])}}'>Left</a></td><td></td>";
                   url = url.replace(':id', Id);

                    $('.check_tree').html(url)
                }else if (!right) {
                    set2 = 1;
                    //alert(right); 
                    var url = "<td>Register</td><td></td><td><a href='{{route('user.showUserForm', [':id','right'])}}'>Right</a></td>";
                    url = url.replace(':id', Id);
                    $('.check_tree').html(url)
                }else{
                     $('.check_tree').html(' ');
                }
                
                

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
    <form action="{{route('user.other.tree.search')}}" method="GET" class="form-inline float-right bg--white">
        <div class="input-group has_append">
            <input type="text" name="username" class="form-control form--control" placeholder="@lang('Search by username')">
            <button class="btn btn--success" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </form>
@endpush



