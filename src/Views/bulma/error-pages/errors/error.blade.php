@extends('common::layout')

@section('main')
    <h2 class="title">{{ $title }}</h2>
    <p class="subtitle">{{ $status_code }} | {{ $status_message }}</p>

    <h3 class="subtitle">{{ $subtitle }}</h3>
    <p><i>{{ $message }}</i></p>

    <br/>

    <div class="message is-info">
        <div class="message-body">
            If you are having trouble, you can call Route Services Business Systems Support on
            <a href="tel:01908784490">01908 784 490</a>
            or e-mail <a href="mailto:rsbusinesssystems@networkrail.co.uk">rsbusinesssystems@networkrail.co.uk</a>
        </div>
    </div>
@endsection
