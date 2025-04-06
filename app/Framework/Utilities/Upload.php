<?php
namespace App\Framework\Utilities;

use App\Framework\Database\Database as DB;

class Upload {

	public static function uploadProfileImg($userid, $imgType, $contestid = "") {
		$file = $_FILES['avatar'];

		$fileName = $_FILES['avatar']['name'];
		$fileTmpName = $_FILES['avatar']['tmp_name'];
		$fileSize = $_FILES['avatar']['size'];
		$fileError = $_FILES['avatar']['error'];
		$fileType = $_FILES['avatar']['type'];

		$fileExt = explode('.', $fileName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpg', 'jpeg', 'png', 'pdf');

		if (in_array($fileActualExt, $allowed)) {
			if ($fileError === 0) {
				if ($fileSize < 5000000) {
					$fileNameNew = uniqid('', true). ".".$fileActualExt;

					if ($imgType == "fearured_image") {
						$fileDestination = __DIR__ . '/../../../public/assets/files/img/'.$fileNameNew;
						move_uploaded_file($fileTmpName, $fileDestination);
						DB::query('UPDATE posts SET featured_image=:source WHERE permalink=:permalink', array(':permalink'=>$userid, ':source'=>$fileNameNew));
					}

					if ($imgType == "fearured_image_update") {
						$fileDestination = __DIR__ . '/../../../public/assets/files/img/'.$fileNameNew;
						move_uploaded_file($fileTmpName, $fileDestination);
						DB::query('UPDATE posts SET featured_image=:source WHERE id=:postid', array(':postid'=>$userid, ':source'=>$fileNameNew));
					}
					
				} else {
					echo "Your file is too big!";
				}
			} else {
				echo "There was an error uploading your file";
			}
		} else {
			//echo "You cannot upload files of this type";
		}
	}

	public static function uploadVendorImg($userid, $imgType, $contestid = "") {
		$file = $_FILES['avatar'];

		$fileName = $_FILES['avatar']['name'];
		$fileTmpName = $_FILES['avatar']['tmp_name'];
		$fileSize = $_FILES['avatar']['size'];
		$fileError = $_FILES['avatar']['error'];
		$fileType = $_FILES['avatar']['type'];

		$fileExt = explode('.', $fileName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpg', 'jpeg', 'png', 'pdf');

		if (in_array($fileActualExt, $allowed)) {
			if ($fileError === 0) {
				if ($fileSize < 5000000) {
					$fileNameNew = uniqid('', true). ".".$fileActualExt;

					if ($imgType == "fearured_image") {
						$fileDestination = __DIR__ . '/../../../public/assets/files/img/'.$fileNameNew;
						move_uploaded_file($fileTmpName, $fileDestination);
						DB::query('UPDATE coupon_vendors SET profile_img=:source WHERE user_id=:user_id', array(':user_id'=>$userid, ':source'=>$fileNameNew));
					}
					
				} else {
					echo "Your file is too big!";
				}
			} else {
				echo "There was an error uploading your file";
			}
		} else {
			//echo "You cannot upload files of this type";
		}
	}

	public static function uploadAdvertImg() {
		$file = $_FILES['avatar'];

		$fileName = $_FILES['avatar']['name'];
		$fileTmpName = $_FILES['avatar']['tmp_name'];
		$fileSize = $_FILES['avatar']['size'];
		$fileError = $_FILES['avatar']['error'];
		$fileType = $_FILES['avatar']['type'];

		$fileExt = explode('.', $fileName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpg', 'jpeg', 'png', 'pdf');

		if (in_array($fileActualExt, $allowed)) {
			if ($fileError === 0) {
				if ($fileSize < 5000000) {
					$fileNameNew = uniqid('', true). ".".$fileActualExt;

					$fileDestination = __DIR__ . '/../../../public/assets/files/img/'.$fileNameNew;
					move_uploaded_file($fileTmpName, $fileDestination);
					DB::query('UPDATE adverts SET img=:source ORDER BY id DESC LIMIT 1', array(':source'=>$fileNameNew));
				} else {
					echo "Your file is too big!";
				}
			} else {
				echo "There was an error uploading your file";
			}
		} else {
			//echo "You cannot upload files of this type";
		}
	}

	public static function uploadEbook($ebookId, $file) {
		$fileName = $file['name'];
		$fileTmpName = $file['tmp_name'];
		$fileSize = $file['size'];
		$fileError = $file['error'];
		$fileType = $file['type'];

		$fileExt = explode('.', $fileName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('pdf', 'doc', 'docs');

		if (in_array($fileActualExt, $allowed)) {
			if ($fileError === 0) {
				if ($fileSize < 5000000) {
					$fileNameNew = uniqid('', true). ".".$fileActualExt;

					$fileDestination = __DIR__ .'/../../../storage/'.$fileNameNew;
					move_uploaded_file($fileTmpName, $fileDestination);
					DB::query('UPDATE ebooks SET file_name=:source WHERE id=:ebookId ORDER BY id DESC', array(':ebookId'=>$ebookId, ':source'=>$fileNameNew));
					return "success";
				} else {
					DB::query('DELETE FROM ebooks WHERE id=:ebookId', [':ebookId'=>$ebookId]);
					return "<span class='error'>Your file is too big!</span>";
				}
			} else {
				DB::query('DELETE FROM ebooks WHERE id=:ebookId', [':ebookId'=>$ebookId]);
				return "<span class='error'>There was an error uploading your file</span>";
			}
		} else {
			DB::query('DELETE FROM ebooks WHERE id=:ebookId', [':ebookId'=>$ebookId]);
			return "<span class='error'>You cannot upload files of this type</span>";
		}
	}

	public static function uploadProductCover($productId, $file) {
		$fileName = $file['name'];
		$fileTmpName = $file['tmp_name'];
		$fileSize = $file['size'];
		$fileError = $file['error'];
		$fileType = $file['type'];

		$fileExt = explode('.', $fileName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpeg', 'png', 'jpg');

		if (in_array($fileActualExt, $allowed)) {
			if ($fileError === 0) {
				if ($fileSize < 5000000) {
					$fileNameNew = uniqid('', true). ".".$fileActualExt;

					$fileDestination = __DIR__ .'/../../../public/assets/files/img/'.$fileNameNew;
					move_uploaded_file($fileTmpName, $fileDestination);
					DB::query('UPDATE products SET preview=:source WHERE id=:productId ORDER BY id DESC', array(':productId'=>$productId, ':source'=>$fileNameNew));
					return "success";
				} else {
					DB::query('DELETE FROM products WHERE id=:productId', [':productId'=>$productId]);
					return "<span class='error'>Your file is too big!</span>";
				}
			} else {
				DB::query('DELETE FROM products WHERE id=:productId', [':productId'=>$productId]);
				return "<span class='error'>There was an error uploading your file</span>";
			}
		} else {
			DB::query('DELETE FROM products WHERE id=:productId', [':productId'=>$productId]);
			return "<span class='error'>Invalide cover image</span>";
		}
	}
}