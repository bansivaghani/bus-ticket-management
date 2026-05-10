<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>CodePen - HTML to PDF via Javascript</title>
  

</head>
<body>
<!-- partial:index.partial.html -->
<div id="content"> 
     <h1>The title goes here</h1> 
    <p>The pararaph goes here</p> 
</div><div id="page"></div> 
<button id="submit">Export to  PDF</button>

<!-- This code example was  found here ...
https://www.quora.com/How-do-I-export-my-HTML-page-as-PDF-using-JavaScript/answer/Jitendraamishra
-->
<!-- partial -->
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.debug.js'></script>

<script>
  var doc = new jsPDF(); 
var specialElementHandlers = { 
    '#editor': function (element, renderer) { 
        return true; 
    } 
};
$('#submit').click(function () { 
    doc.fromHTML($('#content').html(), 15, 15, { 
        'width': 190, 
            'elementHandlers': specialElementHandlers 
    }); 
    doc.save('sample-page.pdf'); 
});
</script>

</body>
</html>
