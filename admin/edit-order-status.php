<?php include_once 'header.php';

$view_id = $_GET['e_id'];

$sql_select = "select * from `order` where `id`='$view_id'";
$data = mysqli_query($conn,$sql_select);
$row = mysqli_fetch_assoc($data);

if (isset($_POST['edited_order']))
{
    $status = $_POST['status'];

    $sql_update = "update `order` set `status`='$status' where `id`='$view_id'";
    mysqli_query($conn,$sql_update);

    header('location:view-more-product-order.php?v_id='.$row['id']);
}

?>

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>تفاصيل المنتج المطلوب توصيله</h1>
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
                <h3 class="card-title">تفاصيل المنتج المطلوب توصيله</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
          <form method="post" enctype="multipart/form-data">
            <div class="card-body">
              <table id="example2" class="table table-bordered">
                  
                  <tr>
                    <th>حالة التوصيل الحالية</th>
                    <td>
                      <select class="form-control" name="status" required>
                        <option value="Pending" <?php if($row['status']=="Pending"){ echo "selected"; } ?>>قيد الانتظار</option>
                        <option value="Delivered" <?php if($row['status']=="Delivered"){ echo "selected"; } ?>>تم التوصيل</option>
                        <option value="Cancelled-By-Supplier" <?php if($row['status']=="Cancelled-By-Supplier"){ echo "selected"; } ?>>ملغى من قبل المورد</option>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <th>معرف المنتج</th>
                    <td><?php echo $row['product_id']; ?></td>
                  </tr>
                  <tr>
                    <th>تاريخ ووقت الطلب</th>
                    <td><?php echo $row['date_time']; ?></td>
                  </tr>
                  <tr>
                    <th>اسم المنتج</th>
                    <td><?php echo $row['name']; ?></td>
                  </tr>
                  <tr>
                    <th>سعر المنتج للقطعة</th>
                    <td><?php echo $row['price']; ?> ر.س</td>
                  </tr>
                  <tr>
                    <th>عدد القطع المطلوب توصيلها</th>
                    <td><?php echo $row['num_product']; ?></td>
                  </tr>
                  <tr>
                    <th>المقاس</th>
                    <td><?php echo $row['size']; ?></td>
                  </tr>
                  <tr>
                    <th>اللون</th>
                    <td><?php echo $row['color']; ?></td>
                  </tr>
                  <tr>
                    <th>عنوان التوصيل</th>
                    <td><?php echo $row['address']; ?></td>
                  </tr>
                  <tr>
                    <th>المدينة</th>
                    <td><?php echo $row['city']; ?></td>
                  </tr>
                  <tr>
                    <th>الرمز البريدي</th>
                    <td><?php echo $row['pincode']; ?></td>
                  </tr>
                  <tr>
                    <th>اسم العميل</th>
                    <td><?php echo $row['cust_name']; ?></td>
                  </tr>
                  <tr>
                    <th>رقم جوال العميل</th>
                    <td><?php echo $row['mobile']; ?></td>
                  </tr>
                  <tr>
                    <th>البريد الإلكتروني للعميل</th>
                    <td><?php echo $row['email']; ?></td>
                  </tr>
                  <tr>
                    <th>طريقة الدفع</th>
                    <td><?php echo $row['payment']; ?></td>
                  </tr>
                  <tr>
                    <th>الصورة 1 (الرئيسية)</th>
                    <td align="center">
                         <div style="width: 250px; height: 200px;"><img src="image/<?php echo $row['image']; ?>" style="height: 100%; width: 100%; object-fit: cover; object-position: top;"></td></div>
                    </td>
                  </tr>

              </table>  

                  <button type="submit" class="btn btn-primary" name="edited_order">تغيير حالة التوصيل الحالية</button>

            </div>
          </form>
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