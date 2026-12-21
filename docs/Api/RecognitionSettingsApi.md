# BhrSdk\RecognitionSettingsApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getCelebrationTemplateImageDownloadUrl()**](RecognitionSettingsApi.md#getCelebrationTemplateImageDownloadUrl) | **GET** /api/v1/community/recognition/settings/celebrations/{celebrationType}/template-images/{fileId}/download-url | Get a Celebration Template Image Download URL |


## `getCelebrationTemplateImageDownloadUrl()`

```php
getCelebrationTemplateImageDownloadUrl($celebration_type, $file_id): \BhrSdk\Model\RewardsAndRecognitionCelebrationTemplateImageDownloadUrlResponseV1
```

Get a Celebration Template Image Download URL

Resolves a short-lived signed URL for an image referenced by the selected persisted celebration template. The fileId must appear on an image node in that template; arbitrary Files API identifiers are rejected.  OAuth Scopes: recognitions:manage

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\RecognitionSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$celebration_type = 'celebration_type_example'; // string | The celebration template containing the image
$file_id = 'file_id_example'; // string | The Files API V2 fileId on an image node in the selected template

try {
    $result = $apiInstance->getCelebrationTemplateImageDownloadUrl($celebration_type, $file_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RecognitionSettingsApi->getCelebrationTemplateImageDownloadUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **celebration_type** | **string**| The celebration template containing the image | |
| **file_id** | **string**| The Files API V2 fileId on an image node in the selected template | |

### Return type

[**\BhrSdk\Model\RewardsAndRecognitionCelebrationTemplateImageDownloadUrlResponseV1**](../Model/RewardsAndRecognitionCelebrationTemplateImageDownloadUrlResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
