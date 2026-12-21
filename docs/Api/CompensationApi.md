# BhrSdk\CompensationApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getEquitySettings()**](CompensationApi.md#getEquitySettings) | **GET** /api/v1/compensation/equity/settings | Get Company Equity Settings |
| [**listCompensationTools()**](CompensationApi.md#listCompensationTools) | **GET** /api/v1/compensation/tools | List Available Compensation Tools |
| [**updateEquitySettings()**](CompensationApi.md#updateEquitySettings) | **PUT** /api/v1/compensation/equity/settings | Update Company Equity Settings |


## `getEquitySettings()`

```php
getEquitySettings(): \BhrSdk\Model\CompensationEquitySettingsResponse
```

Get Company Equity Settings

Retrieves company-level equity settings including calculation type, valuation, shares, pricing, and vesting-related configuration.  OAuth Scopes: equity

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getEquitySettings();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationApi->getEquitySettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\CompensationEquitySettingsResponse**](../Model/CompensationEquitySettingsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCompensationTools()`

```php
listCompensationTools(): \BhrSdk\Model\CompensationToolsResponse
```

List Available Compensation Tools

Returns the list of available compensation tools/settings for the company, including Levels & Bands, Compensation Benchmarking, Compensation Planning, and Total Rewards. Also returns upsell information if applicable.  OAuth Scopes: compensation_tools

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listCompensationTools();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationApi->listCompensationTools: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\CompensationToolsResponse**](../Model/CompensationToolsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateEquitySettings()`

```php
updateEquitySettings($compensation_equity_settings_update_request): \BhrSdk\Model\CompensationEquitySettingsResponse
```

Update Company Equity Settings

Updates company-level equity settings including calculation type, valuation, shares, pricing, and vesting-related configuration.  OAuth Scopes: equity.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$compensation_equity_settings_update_request = new \BhrSdk\Model\CompensationEquitySettingsUpdateRequest(); // \BhrSdk\Model\CompensationEquitySettingsUpdateRequest

try {
    $result = $apiInstance->updateEquitySettings($compensation_equity_settings_update_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationApi->updateEquitySettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **compensation_equity_settings_update_request** | [**\BhrSdk\Model\CompensationEquitySettingsUpdateRequest**](../Model/CompensationEquitySettingsUpdateRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CompensationEquitySettingsResponse**](../Model/CompensationEquitySettingsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
