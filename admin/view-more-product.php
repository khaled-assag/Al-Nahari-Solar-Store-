<?php include_once 'header.php';

$view_id = $_GET['v_id'];

$sql_select = "select * from `product` where `id`='$view_id'";
$data = mysqli_query($conn,$sql_select);
$row = mysqli_fetch_assoc($data);

if(isset($_GET['d_id']))
{
    $delete_id = $_GET['d_id'];

    $sql_delete = "delete from `product` where `id`='$delete_id'";
    mysqli_query($conn,$sql_delete);

    header('location:view-product.php');
}

?>

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>تفاصيل المنتج</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">الرئيسية</a></li>
              <li class="breadcrumb-item active">نموذج عام</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">تفاصيل المنتج</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <table id="example2" class="table table-bordered">
                  
                  <tr>
                    <th>معرف المنتج</th>
                    <td><?php echo $row['id']; ?></td>
                  </tr>
                  <tr>
                    <th>المخزون</th>
                    <td><?php
                      $stock_map = ['In Stock' => 'متوفر', 'Out of Stock' => 'غير متوفر'];
                      echo isset($stock_map[$row['stock']]) ? $stock_map[$row['stock']] : $row['stock'];
                    ?></td>
                  </tr>
                  <tr>
                    <th>اسم المنتج</th>
                    <td><?php echo $row['name']; ?></td>
                  </tr>
                  <tr>
                    <th>سعر المنتج</th>
                    <td><?php echo $row['price']; ?> ر.س</td>
                  </tr>
                  <tr>
                    <th>فئة المنتج</th>
                    <td><?php
                      $cat_map = ['Women' => 'نسائي', 'Men' => 'رجالي', 'Accessories' => 'إكسسوارات'];
                      echo isset($cat_map[$row['category']]) ? $cat_map[$row['category']] : $row['category'];
                    ?></td>
                  </tr>
                  <tr>
                    <th>وسم/عرض المنتج</th>
                    <td><?php echo $row['tag']; ?></td>
                  </tr>
                  <tr>
                    <th>نوع المنتج</th>
                    <td><?php echo $row['type']; ?></td>
                  </tr>
                  <tr>
                    <th>مقاسات المنتج</th>
                    <td><?php echo $row['size']; ?></td>
                  </tr>
                  <tr>
                    <th>ألوان المنتج</th>
                    <td><?php echo $row['color']; ?></td>
                  </tr>
                  <tr>
                    <th>وزن المنتج</th>
                    <td><?php echo $row['weight']; ?></td>
                  </tr>
                  <tr>
                    <th>أبعاد المنتج</th>
                    <td><?php echo $row['dimension']; ?></td>
                  </tr>
                  <tr>
                    <th>نوع المادة</th>
                    <td><?php echo $row['material']; ?></td>
                  </tr>
                  <tr>
                    <th>عنوان موجز للمنتج</th>
                    <td><?php echo $row['one_line_title']; ?></td>
                  </tr>
                  <tr>
                    <th>وصف المنتج</th>
                    <td><?php echo $row['description']; ?></td>
                  </tr>
                  <tr>
                    <th>الصورة 1 (الرئيسية)</th>
                    <td align="center">
                         <div style="width: 250px; height: 200px;"><img src="image/<?php echo $row['image1']; ?>" style="height: 100%; width: 100%; object-fit: cover; object-position: top;"></td></div>
                    </td>
                  </tr>
                  <tr>
                    <th>الصورة 2</th>
                    <td align="center">
                         <div style="width: 250px; height: 200px;"><img src="image/<?php echo $row['image2']; ?>" style="height: 100%; width: 100%; object-fit: cover; object-position: top;"></td></div>
                    </td>
                  </tr>
                  <tr>
                    <th>الصورة 3</th>
                    <td align="center">
                         <div style="width: 250px; height: 200px;"><img src="image/<?php echo $row['image3']; ?>" style="height: 100%; width: 100%; object-fit: cover; object-position: top;"></td></div>
                    </td>
                  </tr>

                  </table>

                  <a href="edit-product.php?e_id=<?php echo $row['id']; ?>" class="btn btn-primary">تعديل تفاصيل المنتج</a>
                  <br>
                  <a href="view-product.php?d_id=<?php echo $row['id']; ?>" class="btn btn-primary">حذف المنتج</a>
                   <br>
                  <a href="view-product.php" class="btn btn-primary">العودة لقائمة المنتجات</a>
 
            </div>
            <!-- /.card -->
                </form>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include_once 'footer.php'; ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<?php include_once 'scripts.php'; ?>