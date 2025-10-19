<?php
/**
 * Copyright (c) Since 2025 CodeNish Technology Pvt Ltd - All Rights Reserved
 *
 * @link       https://www.codenish.com
 * @author     CodeNish Techology <info@codenish.com>
 * @license    https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 *
 * Error Code Description
 * * 41001: Invalid encodingAesKey
 * * 41003: AES decryption failed
 * * 41004: Invalid decrypted buffer
 * * 41005: Base64 encryption failed
 * * 41016: Base64 decryption failed
 */

namespace InnoShop\RestAPI\Libraries\MiniApp;

class ErrorCode
{
    public static int $OK = 0;

    public static int $IllegalAesKey = -41001;

    public static int $IllegalIv = -41002;

    public static int $IllegalBuffer = -41003;

    public static int $DecodeBase64Error = -41004;
}
