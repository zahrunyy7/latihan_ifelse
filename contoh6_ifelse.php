<?php 
// Expression: Memeriksa apakah hari ini adalah hari kerja
if (date('N') < 6) : 
    // statement1;
    echo "Hari ini adalah hari kerja. 💻<br>"; 

    // statement2;
    echo "Waktunya untuk bekerja dan produktif! 💪<br>"; 
else:
    // statement3;
    echo "Hari ini adalah akhir pekan. 🎉<br>"; 
endif;
?>
