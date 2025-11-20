<html>
<head>
    <title>Quaxar Customer Hangar | Nuevo registro</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<!-- Save for Web Slices (PAIC1.png) -->
<table id="Tabla_01" width="700" height="auto" border="0" cellpadding="0" cellspacing="0" align="center">
    <tr>
        <td colspan="4">
            <img src="http://quaxar.com/PAIC/Calidad_01.png" width="700" height="auto" alt="PAIC" title="PAIC" border="0" style="display:block;">
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <p> &nbsp; </p>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <h3> Tu encuesta <strong>{{ $data_source_name }}</strong> tiene un nuevo registro</h3>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <ul>
                @foreach($data as $key => $value)
                    <li>
                        <p> <strong>{{$key}} </strong> <br> {{$value}} </p>
                    </li>
                @endforeach
            </ul>
        </td>
    </tr>
    <tr>
        <td colspan="4"><a href="http://system.quaxarcustomerhangar.com/login" target="_blank"><img src="http://quaxar.com/PAIC/PAIC1_04.png" width="700" height="53" alt="PAIC" title="PAIC" border="0" style="display:block;"></a></td>
    </tr>
    <tr>
        <td><a href="https://twitter.com/quaxar" target="_blank"><img src="http://quaxar.com/PAIC/PAIC1_05.png" width="112" height="112" alt="PAIC" title="PAIC" border="0" style="display:block;"></a></td>
        <td><a href="https://www.facebook.com/Quaxar/" target="_blank"><img src="http://quaxar.com/PAIC/PAIC1_06.png" width="68" height="112" alt="PAIC" title="PAIC" border="0" style="display:block;"></a></td>
        <td>
            <img src="http://quaxar.com/PAIC/PAIC1_07.png" width="174" height="112" alt="PAIC" title="PAIC" border="0" style="display:block;"></td>
        <td><a href="http://www.quaxar.com/eng/indexESP.html" target="_blank"><img src="http://quaxar.com/PAIC/PAIC1_08.png" width="346" height="112" alt="PAIC" title="PAIC" border="0" style="display:block;"></a></td>
    </tr>
</table>
<!-- End Save for Web Slices -->
</body>
</html>
