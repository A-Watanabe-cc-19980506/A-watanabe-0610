<!DOCTYPE html>
<html>
    <body>
        <?php
            $list1 = array(1,91,111,201);
            $list2 = array(1,100,101,301);
            $list3 = array(2000,2010,2030,2040);
            function additionFor($list){
                $result = 0;
                $count = count($list);
                for($i = 0; $i < $count; $i++){
                    $result += $list[$i];
                }
                echo "{$result}<br>";
            }
            additionFor($list1);

            function additionWhile($list){
                $result = 0;
                $count = count($list);
                $i = 0;
                while($i < $count){
                    $result += $list[$i];
                    $i++;
                }
                echo "{$result}<br>";
            }
            additionWhile($list2);

            function additionForeach($list){
                $result = 0;
                foreach($list as $number){
                    $result += $number;
                }
                echo "{$result}<br>";
            }
            additionForeach($list3);
        ?>
    </body>
</html>
