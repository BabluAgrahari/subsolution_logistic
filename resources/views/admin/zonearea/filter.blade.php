<div class="row mb-2" id="filter" <?= (empty($filter)) ? "style='display:none'" : "" ?>>
    <div class="col-md-12 ml-auto">
        <form action="{{url('admin/zone-area')}}" method="GET">
            <div class="row" style="margin-top: 10px;">
                <div class="col-md-3 pl-2" style="margin-left: 5px;">
                    <input type="text" class="form-control form-control-sm" placeholder="Area Name" value="<?= !empty($filter['area_name']) ? $filter['area_name'] : '' ?>" name="area_name" />
                </div>

                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" placeholder="State" value="<?= !empty($filter['state']) ? $filter['state'] : '' ?>" name="state" />
                </div>

                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" placeholder="City" value="<?= !empty($filter['city']) ? $filter['city'] : '' ?>" name="city" />
                </div>


                <div class="col-md-2">
                    <button type="submit" class="btn btn-success btn-sm mt-2"><i class="fas fa-search"></i>&nbsp;Search</button>
                    <a href="{{ url('admin/zone-area') }}" class="btn btn-danger btn-sm mt-2"><i class="fas fa-eraser"></i>&nbsp;Clear</a>
                </div>
            </div>
        </form>

    </div>
</div>