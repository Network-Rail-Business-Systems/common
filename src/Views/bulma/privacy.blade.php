<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="content">
            <h2>How information about you will be used</h2>
            <p>This privacy policy relates to personal data processed by Network Rail Infrastructure Ltd, the data controller, via the following site:</p>
            <ul>
                <li>{{ config('app.url') }}</li>
            </ul>

            <h2>What information about you is held</h2>
            <p>The following personal data is stored within the system and within functional cookies:</p>
            <ul>
                @foreach($privacy as $entry)
                    <li>{{ $entry }}</li>
                @endforeach
            </ul>

            <h2>How your information may be processed</h2>
            <p>Personal data will be processed for the purposes of contacting you and for the provision of services.</p>
            <p>Personal data will also be processed for usage analytics to help guide improvements to the system.</p>
            <p>Personal data will be disclosed to Network Rail employees who require access in order to organise provision of services.</p>
            <p>Personal data will also be disclosed to third parties which are contracted by Network Rail in order to provide services on Network Rail's behalf (for example, vehicle hire services and fuel cards).</p>
            <p>Individuals whose personal data is processed have the right to access their data and the right to ask for their data to be amended (for example, if it is inaccurate).</p>
            <p>Personal data will not be transferred outside the European Economic Area.</p>

            <h2>Who you can talk to about privacy</h2>
            <p>If you need any further information,
                <a href="{{ route('enquiry') }}">contact the support team</a>.
            </p>
            <p>If you wish to raise a concern or speak with a Network Rail Data Protection Officer, you may e-mail them at:
                <a href="mailto:data.protection@networkrail.co.uk">data.protection@networkrail.co.uk</a>.
            </p>
            <p>Last reviewed on: 09/04/2026</p>
        </div>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
