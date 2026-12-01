<?php 

  session_start();
  include_once '../config/helpers.php';

  $numbers = getData('numbers', 'user_id', $_SESSION['user_id'], 'ORDER BY id DESC LIMIT 5', true);
  $numberCount = getCount('numbers', $_SESSION['user_id']);
  ob_start();
  $pageTitle = "حياك الله، " . $_SESSION['name'];


  if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_POST['toggle_status'])) {

      $id = (int) $_POST['number_id'];
     
      $stmt = $con->prepare("
          UPDATE numbers
          SET status = CASE
              WHEN status = 0 THEN 1
              ELSE 0
          END
          WHERE id = ?
      ");

      $stmt->execute([$id]);

      header("Location: " . $_SERVER['PHP_SELF']);
      exit;
    }
    
    if (isset($_POST['number'])) {
        $num = str_replace(' ', '', htmlspecialchars($_POST['number']));

        $sql = "SELECT * FROM numbers WHERE number LIKE ?";
        $params = ['%' . $num . '%'];

        if ($_SESSION['role'] != 0) {
            $sql .= " AND user_id = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        try {

          $stmt = $con->prepare($sql);
          $stmt->execute($params);
          
          $searchedNum = $stmt->fetchAll(PDO::FETCH_ASSOC);


          if(empty($searchedNum['user_id'])) {
            $msg = 'يرجى إدخال رقم صحيح !';
          }else {
            $searchedNum = getData('numbers', 'user_id', $_SESSION['user_id'], 'ORDER BY id DESC', true);
          }

        }catch(PDOException $e) {
          echo $sql . "<br>" . $e->getMessage();
        }
    }
  }
?>
  <section class="container mb-5">
     <?php if(isset($_POST['number'])) {
        if(!empty($searchedNum)) {
        ?>
        
          <div class="table-responsive small my-5">
            <table class="w-100 view-numbers-table">
                <thead>
                  <tr>
                    <th scope="col">الرقم</th>
                    <th scope="col">السعر</th>
                    <th scope="col">التصنيف</th>
                    <th scope="col">الحالة</th>
                    <th scope="col">تحكم</th>
                  </tr>
                </thead>
                <tbody>
                    <?php foreach($searchedNum as $number):?>
                      <tr>
                          <td dir="ltr"> <?php 
                              if($number['number_two']) {
                                echo $number['number'] .' - '. $number['number_two'];
                              }else {
                                echo $number['number'];
                              }
                            ?></td>
                          <td><?php echo $number['price']?></td>
                          <td><?php echo categoryNameToNumber($number['category'], true)?></td>
                          <td>
                            <form method="POST">
                                <input type="hidden" name="number_id" value="<?= $number['id'] ?>">

                                <?php if($number['status']) { ?>
                                  <button type="submit" name="toggle_status" class="switch sold">
                                      مباع
                                  </button>
                                <?php }else {?>
                                  <button type="submit" name="toggle_status" class="switch">
                                    معروض
                                  </button>
                                <?php } ?>

                            </form>
                          </td>
                          <td rowspan="2" class="d-flex justify-content-between align-items-center">
                            <a href="../admin/edit_number.php?id=<?php echo $number['id'] ?>" class="text-decoration-none">
                                <i class="fa-solid fa-pen-to-square text-primary "></i>
                            </a>
                            <a href="../admin/delete_number.php?id=<?php echo $number['id'] ?>"
                              onclick="return confirm('هل أنت متأكد من حذف هذا الرقم؟');">                  
                              <i class="fa-solid fa-trash text-danger"></i>
                            </a>
                          </td>
                        </tr>
                    <?php endforeach?>
                </tbody>
            </table>
          </div>
        <?php }else { ?>
          <div class=" p-2 mb-4 d-flex justify-content-center align-items-center gap-2">
              <h3>لا توجد نتائج مطابقة</h3>
              <a href="index.php"><i class="fa-solid fa-x fs-2"></i></a>
          </div>
    <?php 
        }
      }?>
    <div class="boxes row text-white gap-4 text-center">
      <div style="background-color: #d4a373;" class="box col bg-gradient rounded pt-4 shadow-md">
        <h2 class="fs-1"><?php echo $numberCount?></h2>
        <p class="fw-bold">عدد الأرقام المتاحة</p>
      </div>
    </div>
  </section>
  
  <?php if(!empty($numbers)) {?>
    <div class="table-responsive my-5">
      <h4>آخر الأرقام المضافة</h4>
      <table class="w-100 view-numbers-table">
          <thead>
            <tr>
              <th scope="col">الرقم</th>
              <th scope="col">السعر</th>
              <th scope="col">التصنيف</th>
              <th scope="col">تحكم</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($numbers as $key => $number):?>
              <tr>
                <td dir="ltr"><?php 
                    if($number['number_two']) {
                      echo $number['number'] .' - '. $number['number_two'];
                    }else {
                      echo $number['number'];
                    }
                  ?></td>
                <td><?php echo $number['price']?></td>
                <td><?php echo categoryNameToNumber($number['category'], true)?></td>

                <td rowspan="2" class="d-flex justify-content-between align-items-center">
                <a href="../admin/edit_number.php?id=<?php echo $number['id'] ?>" class="text-decoration-none">
                      <i class="fa-solid fa-pen-to-square text-primary "></i>
                  </a>
                  <a href="../admin/delete_number.php?id=<?php echo $number['id'] ?>"
                    onclick="return confirm('هل أنت متأكد من حذف هذا الرقم؟');">                  
                    <i class="fa-solid fa-trash text-danger"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach?>
          </tbody>
      </table>
    </div>
<?php 
  }
  $content = ob_get_clean();

  include_once '../admin/main.php';
?>


