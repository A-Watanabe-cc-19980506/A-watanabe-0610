<!DOCTYPE html>
<html>
    <body>
        <?php
            $list1 = array(1,91,111,201);
            $list2 = array(1,100,101,301);
            $list3 = array(2000,2010,2030,2040);
            function AdditionFor($list){
                $result = 0;
                $count = count($list);
                for($i = 0; $i < $count; $i++){
                    $result += $list[$i];
                }
                echo "{$result}<br>";
            }
            AdditionFor($list1);

            function AdditionWhile($list){
                $result = 0;
                $count = count($list);
                $i = 0;
                while($i < $count){
                    $result += $list[$i];
                    $i++;
                }
                echo "{$result}<br>";
            }
            AdditionWhile($list2);

            function AdditionForeach($list){
                $result = 0;
                foreach($list as $number){
                    $result += $number;
                }
                echo "{$result}<br>";
            }
            AdditionForeach($list3);
        ?>
    </body>
</html>
