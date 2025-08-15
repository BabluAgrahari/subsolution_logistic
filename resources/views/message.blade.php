

@if ($message = Session::get('success'))
<div class="alert alert-danger alert-dismissible fade text-danger show" role="alert">
    <span>{{ $message }}</span>
    <!-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> -->
</div>
@endif

@if ($message = Session::get('warning'))
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($message = Session::get('info'))
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif





<!-- for($i=0;$i<=100000;$i++){

$records[] = [
    'name'=>'Student'.$i,
    'class'=>$i.'th',
    'father_name'=>'test',
    'roll_no'=>rand(123456,999999),
    'gender'=>'male',
    'address'=>'test Address',
    'phone'=>rand(1234561234,9999999999),
    'pinCode'=>rand(123456,999999),
    'date_borth'=>'',
    'city'=>'delhi',
    'state'=>'new-delhi',
    'status'=>1

];
}

$chunk = array_chunk($records,1000);

foreach($chunk as $ch){
Student::insert($ch);
} -->

