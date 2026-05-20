<?php include_once 'header.php';

if (isset($_POST['submit_product']))
{
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $tag = implode(', ',$_POST['tag']);
    $type = $_POST['type'];
    $size = implode(', ',$_POST['size']);
    $color = implode(', ',$_POST['color']);
    $one_line_title = $_POST['one_line_title'];
    $description = $_POST['description'];
    $weight = $_POST['weight'];
    $dimension = $_POST['dimension'];
    $material = $_POST['material'];
    $stock = $_POST['stock'];
    $image1 = rand(1,1000000).$_FILES['image1']['name'];
    $image2 = rand(1,1000000).$_FILES['image2']['name'];
    $image3 = rand(1,1000000).$_FILES['image3']['name'];

    $path1 = 'image/'.$image1;
    $path2 = 'image/'.$image2;
    $path3 = 'image/'.$image3;

    move_uploaded_file($_FILES['image1']['tmp_name'],$path1);
    move_uploaded_file($_FILES['image2']['tmp_name'],$path2);
    move_uploaded_file($_FILES['image3']['tmp_name'],$path3);


    $sql_insert = "insert into `product`(`name`,`price`,`category`,`tag`,`type`,`one_line_title`,`size`,`color`, `description`,`weight`,`dimension`,`material`,`image1`,`image2`,`image3`,`stock`)values('$name','$price','$category','$tag','$type','$one_line_title','$size','$color','$description','$weight','$dimension','$material','$image1','$image2','$image3','$stock')";
    mysqli_query($conn,$sql_insert);

    header('location:add-product.php');

}

?>

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>إضافة منتج جديد</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-left">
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
                <h3 class="card-title">إضافة منتج جديد</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post" enctype="multipart/form-data">
            
                  <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">اسم/عنوان المنتج</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="أدخل عنوان الصورة الجديدة" name="name" maxlength="40" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">السعر</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" maxlength="50" placeholder="أدخل بعض تفاصيل الصورة الجديدة" name="price" maxlength="50" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">فئة المنتج</label>
                    <select class="form-control" name="category" required>
                      <option selected disabled>-اختر فئة المنتج-</option>
                      <option value="Women">النساء</option>
                      <option value="Men">الرجال</option>
                      <option value="Accessories">الإكسسوارات</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">وسم المنتج (حسب العرض)</label>
                      <div>
                        <input type="checkbox" name="tag[]" value="Best-seller"> الأكثر مبيعاً <br>
                        <input type="checkbox" name="tag[]" value="Featured"> مميز <br>
                        <input type="checkbox" name="tag[]" value="Sale"> تخفيضات <br>
                        <input type="checkbox" name="tag[]" value="Top-rate"> الأعلى تقييماً <br>
                     </div>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">نوع المنتج</label>
                    <select class="form-control" name="type" required>
                      <option selected disabled>-اختر نوع المنتج-</option>
                      <option value="Shirt">قميص</option>
                      <option value="T-shirt">تي شيرت</option>
                      <option value="Jeans">جينز</option>
                      <option value="Cotton-pent">بنطلون قطني</option>
                      <option value="Top">بلوزة</option>
                      <option value="Kurti">كورتي</option>
                      <option value="Sarwar">سروال</option>
                      <option value="Capri">كابري</option>
                      <option value="Belt">حزام</option>
                      <option value="Gogles">نظارات</option>
                      <option value="Purse">محفظة</option>
                      <option value="Cap">قبعة</option>
                      <option value="Shoes">أحذية</option>
                      <option value="Socks">جوارب</option>
                      <option value="Watch">ساعة</option>
                      <option value="Bag">حقيبة</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">اختر المقاس المتاح للمنتج</label>
                      <div>
                        <input type="checkbox" name="size[]" value="S - Small"> S - صغير <br>
                        <input type="checkbox" name="size[]" value="M - Medium"> M - متوسط <br>
                        <input type="checkbox" name="size[]" value="L - Large"> L - كبير <br>
                        <input type="checkbox" name="size[]" value="XL - Extra Large"> XL - كبير جداً <br>
                        <input type="checkbox" name="size[]" value="XXL - Extra Extra Large"> XXL - كبير جداً جداً <br>
                     </div>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">اختر اللون المتاح للمنتج</label>
                      <div>
                        <input type="checkbox" name="color[]" value="Black"> أسود <br>
                        <input type="checkbox" name="color[]" value="Blue"> أزرق <br>
                        <input type="checkbox" name="color[]" value="Gray"> رمادي <br>
                        <input type="checkbox" name="color[]" value="Green"> أخضر <br>
                        <input type="checkbox" name="color[]" value="Red"> أحمر <br>
                        <input type="checkbox" name="color[]" value="White"> أبيض <br>
                     </div>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">عنوان من سطر واحد للمنتج</label>
                    <textarea type="text" class="form-control" id="exampleInputPassword1" placeholder="أدخل عنواناً من سطر واحد للمنتج" name="one_line_title" maxlength="100" required></textarea>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">وصف المنتج</label>
                    <textarea rows="10" type="text" class="form-control" id="exampleInputPassword1" placeholder="أدخل وصف المنتج" name="description" maxlength="500" required></textarea>
                  </div>

                   <div class="form-group">
                    <label for="exampleInputPassword1">وزن المنتج (بالكيلو جرام)</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="أدخل وزن المنتج" name="weight" maxlength="10" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">أبعاد المنتج (بالسنتيمتر)</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="أدخل أبعاد المنتج" name="dimension" maxlength="20" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">نوع المادة المستخدمة في المنتج</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="أدخل نوع المادة المستخدمة في المنتج" name="material" maxlength="50" required>
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">الصورة 1 (الصورة الرئيسية)</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image1" required>
                        <label class="custom-file-label" for="exampleInputFile">اختر الصورة</label>
                      </div>
                    </div> 
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">الصورة 2</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image2" required>
                        <label class="custom-file-label" for="exampleInputFile">اختر الصورة</label>
                      </div>
                    </div> 
                  </div>

                  <div class="form-group">
                    <label for="exampleInputFile">الصورة 3</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image3" required>
                        <label class="custom-file-label" for="exampleInputFile">اختر الصورة</label>
                      </div>
                    </div> 
                  </div>

                  <div class="form-group">
                    <label for="exampleInputPassword1">حالة المخزون</label>
                    <select class="form-control" name="stock" required>
                      <option selected disabled>-اختر مدى توفر المنتج-</option>
                      <option value="In Stock">متوفر</option>
                      <option value="Out of Stock">غير متوفر</option>
                    </select>
                  </div>

                <!-- /.card-body -->
           
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary" name="submit_product">إرسال</button>
                </div>


              </form>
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