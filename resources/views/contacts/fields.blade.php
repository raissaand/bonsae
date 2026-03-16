<!-- Person Name Field -->
<div class="form-group col-sm-6">
    {!! Form::label('person_name', 'Person Name:') !!}
    {!! Form::text('person_name', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Type Field -->
<div class="form-group col-sm-6">
    {!! Form::label('type', 'Type:') !!}
    {!! Form::text('type', null, ['class' => 'form-control', 'required', 'maxlength' => 20, 'maxlength' => 20]) !!}
</div>

<!-- Value Field -->
<div class="form-group col-sm-6">
    {!! Form::label('value', 'Value:') !!}
    {!! Form::text('value', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Create At Field -->
<div class="form-group col-sm-6">
    {!! Form::label('create_at', 'Create At:') !!}
    {!! Form::text('create_at', null, ['class' => 'form-control','id'=>'create_at']) !!}
</div>

@push('page_scripts')
    <script type="text/javascript">
        $('#create_at').datepicker()
    </script>
@endpush