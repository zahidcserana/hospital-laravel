<?php

function invalidMobileNumber($mobile)
{
    return true;

    if (!preg_match('/^(((\+|00)?880)|0)(\d){10}$/', $mobile)) {
        return true;
    }
}

function generate_random_alpha_string($length)
{
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $str = "";
    $size = strlen( $chars );
    for( $i = 0; $i < $length; $i++ ) {
        $str .= $chars[ rand( 0, $size - 1 ) ];
    }

    return $str;
}

function generate_random_alpha_cap_string($length)
{
    $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $str = "";
    $size = strlen( $chars );
    for( $i = 0; $i < $length; $i++ ) {
        $str .= $chars[ rand( 0, $size - 1 ) ];
    }

    return $str;
}

function generate_random_serial_number($length) {
    $result = str_pad(mt_rand(1,99999999),$length,'0',STR_PAD_LEFT);
    return $result;
}

function generate_adn_serial() {
    return generate_random_alpha_string(6).date('Ymd').generate_random_serial_number(8);
}

function generate_custom_serial($prefix='',$alpha_length=0,$date_format='Ymd') {
    return $prefix.generate_random_alpha_cap_string($alpha_length).date($date_format);
}

function translate_numbers($string, $lang)
{
    $output = "";
    if ($lang == 'bn') {
        $bn_digits = array('০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯');
        $output = str_replace(range(0, 9), $bn_digits, $string);
    } else {
        $output = $string;
    }
    return $output;
}

function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote = $_SERVER['REMOTE_ADDR'];

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        $ip = $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        $ip = $forward;
    } else {
        $ip = $remote;
    }

    return $ip;
}

function makeSlug($title)
{
    $title = strtolower($title);
    $title = str_replace(' ', '_', $title);
    return $title;
}

function isEnglishWord($string)
{

    $string = strip_tags($string);

    if (strlen($string) != strlen(utf8_decode($string))) {
        return false;
    } else {
        return true;
    }
}

function wordSummery($string, $maxlength)
{
    $string = strip_tags($string);

    if ($string) {
        if (strlen($string) < 30) {
            return $string;
        }
        $text = substr($string, 0, strrpos(substr($string, 0, $maxlength), ' '));
        return $text;
    } else {
        return '';
    }
}

function compressImageTmp($source)
{
    $info = getimagesize($source);

    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source);

    elseif ($info['mime'] == 'image/gif')
        $image = imagecreatefromgif($source);

    elseif ($info['mime'] == 'image/png')
        $image = imagecreatefrompng($source);
    return $image;
}


function getImageType($source)
{
    $info = getimagesize($source);
    return $info['mime'];
}

/*
 * $destinationPath = '/path/'
 * compressImage(string Processed signature, string Image Path, string Image Type',int Max Width,int Max Height, int Quality(%));
 * return string
 */

function profilePhotoUploads($request, $destinationPath, $name, $max_width = '', $max_height = '', $imageQuality = '')
{
    try {

        if ($request->hasFile($name)) {

            $file = $request->file($name);

            $imageType = getImageType($file);
            $resizeImage = compressImageTmp($file);

            $orginalName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $request->file($name)->move(public_path($destinationPath), $orginalName);
            $image_path = $destinationPath . $orginalName;


            compressImage($resizeImage, $image_path, $imageType, $max_width, $max_height, $imageQuality);


            return $image_path;
        }

    } catch (Exception $e) {
        echo 'Caught exception: ', $e->getMessage(), "\n";
    }
}


function getYoutubeID($url)
{
    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
    $youtube_id = $match[1] ?? '';
    return $youtube_id;
}


function compressImage($compressImageTmp, $image_path = '', $type = '', $max_width = '', $max_height = '', $imageQuality = '')
{

// Takes the sourcefile (path/to/image.jpg) and makes a thumbnail from it
// and places it at endfile (path/to/thumb.jpg).

    $width = imagesx($compressImageTmp);
    $height = imagesy($compressImageTmp);

    if (!$max_width || !$max_height) {
        $newwidth = $width;
        $newheight = $height;
    } else {
        if ($width > $height) {
            if ($width < $max_width)
                $newwidth = $width;
            else
                $newwidth = $max_width;
            $divisor = $width / $newwidth;
            $newheight = floor($height / $divisor);
        } else {
            if ($height < $max_height)
                $newheight = $height;
            else
                $newheight = $max_height;
            $divisor = $height / $newheight;
            $newwidth = floor($width / $divisor);
        }
    }


// Create a new temporary image.
    $tmpimg = imagecreatetruecolor($newwidth, $newheight);

    imagealphablending($tmpimg, false);
    imagesavealpha($tmpimg, true);

// Copy and resize old image into new image.
    imagecopyresampled($tmpimg, $compressImageTmp, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

// Save thumbnail into a file.

//compressing the file

    switch ($type) {
        case'image/png':
            if (!$imageQuality) {
                $imageQuality = 0;
            } else {
                $imageQuality = ceil(9 * $imageQuality / 100);
            }

            imagepng($tmpimg, '.' . $image_path, $imageQuality);
            break;
        case'image/jpeg':
            if (!$imageQuality) {
                $imageQuality = 0;
            } else {
                $imageQuality = ceil(100 * $imageQuality / 100);
            }
            imagejpeg($tmpimg, '.' . $image_path, $imageQuality);
            break;
        case'image/gif':
            if (!$imageQuality) {
                $imageQuality = 0;
            } else {
                $imageQuality = ceil(9 * $imageQuality / 100);
            }
            imagegif($tmpimg, '.' . $image_path, $imageQuality);
            break;
    }

// release the memory
    imagedestroy($tmpimg);
    imagedestroy($compressImageTmp);
}




