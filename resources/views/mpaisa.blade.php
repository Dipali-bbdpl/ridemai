<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mpaisa</title>
</head>
<body>
    <form id="mpaisa" action="{{$data['desturl']}}">
        <input type="hidden" value="{{$data['url']}}" name="url" />
        <input type="hidden" value="{{$data['tID']}}" name="tID" />
        <input type="hidden" value="{{$data['amt']}}" name="amt" />
        <input type="hidden" value="{{$data['cID']}}" name="cID" />
        <input type="hidden" value="{{$data['iDet']}}" name="iDet" />
        <input type="hidden" value="{{$data['rID']}}" name="rID" />
    </form>

       <script>
        
        var tID = {!! json_encode(  $data['tID']) !!}; 
        console.log(tID, 'tID');
        // Submit the form when the page loads
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('mpaisa').submit();
        });
    </script>
</body>
</html>