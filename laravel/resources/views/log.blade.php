<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    {{-- Sets the HTML language attribute dynamically based on the current application locale --}}
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $file }}</title> {{-- Displays the log filename in the browser tab --}}
    </head>
    <body>
        <h1> Log : {{$file}} </h1>
        
        {{-- The <pre> tag is used here to preserve whitespace and line breaks, ensuring the log content remains readable --}}
        <pre> 
{{$content}}
        </pre>
        <hr/>

        {{-- Conditional rendering: Checks if a deletion route is provided. If null, the delete button is hidden --}}
        @if($route !== null)
        <form action="{{$route}}" method="POST" style="margin:16px;">
            {{-- Laravel's CSRF protection directive. Essential for security on POST requests to prevent cross-site request forgery --}}
            @csrf
            <input type="submit" value="Effacer le fichier" style="color: red; font-weight: 800; font-size: large; padding: 16px;" />
        </form>
        @endif
    </body>
</html>