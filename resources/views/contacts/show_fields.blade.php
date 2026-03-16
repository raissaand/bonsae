<!-- Person Name Field -->
<div class="col-sm-12">
    {!! Form::label('person_name', 'Person Name:') !!}
    <p>{{ $contact->person_name }}</p>
</div>

<!-- Type Field -->
<div class="col-sm-12">
    {!! Form::label('type', 'Type:') !!}
    <p>{{ $contact->type }}</p>
</div>

<!-- Value Field -->
<div class="col-sm-12">
    {!! Form::label('value', 'Value:') !!}
    <p>{{ $contact->value }}</p>
</div>

<!-- Create At Field -->
<div class="col-sm-12">
    {!! Form::label('create_at', 'Create At:') !!}
    <p>{{ $contact->create_at }}</p>
</div>

