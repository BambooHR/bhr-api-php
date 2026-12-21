# BhrSdk\CustomTablesApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createPublicCustomTable()**](CustomTablesApi.md#createPublicCustomTable) | **POST** /api/v1/hris/custom-tables | Create Custom Table |
| [**createPublicCustomTableField()**](CustomTablesApi.md#createPublicCustomTableField) | **POST** /api/v1/hris/custom-tables/{customTableId}/fields | Create Custom Table Field |
| [**deletePublicCustomTableField()**](CustomTablesApi.md#deletePublicCustomTableField) | **DELETE** /api/v1/hris/custom-tables/{customTableId}/fields/{fieldId} | Delete Custom Table Field |
| [**getCustomTable()**](CustomTablesApi.md#getCustomTable) | **GET** /api/v1/hris/custom-tables/{customTableId} | Get Custom Table |
| [**listCustomTables()**](CustomTablesApi.md#listCustomTables) | **GET** /api/v1/hris/custom-tables | List Custom Tables |
| [**reorderPublicCustomTableFields()**](CustomTablesApi.md#reorderPublicCustomTableFields) | **PATCH** /api/v1/hris/custom-tables/{customTableId}/fields/reorder | Reorder Custom Table Fields |
| [**updatePublicCustomTable()**](CustomTablesApi.md#updatePublicCustomTable) | **PUT** /api/v1/hris/custom-tables/{customTableId} | Update Custom Table |


## `createPublicCustomTable()`

```php
createPublicCustomTable($custom_table_request): \BhrSdk\Model\CustomTableViewObject
```

Create Custom Table

Creates a new custom table together with its columns in a single request. The `tab` value is the target tab's page ID; use Custom Fields > List Custom Fields (`list-custom-fields`) to find the `pageId` of an existing field on the desired tab. Use this to create a table backed by multiple columns. For adding a column to a table that already exists, use Create Custom Table Field (`create-public-custom-table-field`) instead. For a single standalone field not backed by a table, use Custom Fields > Create Custom Field (`create-public-custom-field`) instead.  OAuth Scopes: employee:custom_fields.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_request = new \BhrSdk\Model\CustomTableRequest(); // \BhrSdk\Model\CustomTableRequest

try {
    $result = $apiInstance->createPublicCustomTable($custom_table_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->createPublicCustomTable: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_request** | [**\BhrSdk\Model\CustomTableRequest**](../Model/CustomTableRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CustomTableViewObject**](../Model/CustomTableViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPublicCustomTableField()`

```php
createPublicCustomTableField($custom_table_id, $custom_table_field_request): \BhrSdk\Model\CustomTableFieldViewObject
```

Create Custom Table Field

Add a new column to an existing custom table; the new column is appended after the table's current columns. Requires the acting user to be an owner-admin. To create a table together with its initial columns, use Create Custom Table (`create-public-custom-table`) instead. To edit an existing column or replace the table's full column set, use Update Custom Table (`update-public-custom-table`) instead. For a single standalone field not backed by a table, use Custom Fields > Create Custom Field (`create-public-custom-field`) instead.  OAuth Scopes: employee:custom_fields.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_id = 123; // string | The ID of the custom table to add a field to.
$custom_table_field_request = new \BhrSdk\Model\CustomTableFieldRequest(); // \BhrSdk\Model\CustomTableFieldRequest

try {
    $result = $apiInstance->createPublicCustomTableField($custom_table_id, $custom_table_field_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->createPublicCustomTableField: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_id** | **string**| The ID of the custom table to add a field to. | |
| **custom_table_field_request** | [**\BhrSdk\Model\CustomTableFieldRequest**](../Model/CustomTableFieldRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CustomTableFieldViewObject**](../Model/CustomTableFieldViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePublicCustomTableField()`

```php
deletePublicCustomTableField($custom_table_id, $field_id)
```

Delete Custom Table Field

Deletes a single column from a custom table, including all data stored in it, and removes the field from any custom reports that reference it. This cannot be undone. Requires the acting user to be an owner-admin. Use this to remove one column; a 404 is returned when the table does not exist, when the field does not exist, or when the field exists but belongs to a different table, so repeating a delete returns 404 rather than succeeding. To replace the table's entire column set in a single request, use Update Custom Table (`update-public-custom-table`) instead. For a standalone field not backed by a table, use Custom Fields > Archive Custom Field (`archive-public-custom-field`) instead, which soft-archives the field rather than permanently deleting it.  OAuth Scopes: employee:custom_fields.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_id = 123; // string | The ID of the custom table to delete a field from.
$field_id = 456; // string | The ID of the custom table field to delete.

try {
    $apiInstance->deletePublicCustomTableField($custom_table_id, $field_id);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->deletePublicCustomTableField: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_id** | **string**| The ID of the custom table to delete a field from. | |
| **field_id** | **string**| The ID of the custom table field to delete. | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCustomTable()`

```php
getCustomTable($custom_table_id): \BhrSdk\Model\CustomFieldDefinitionResponseObject
```

Get Custom Table

Returns one custom table definition with its fields. IDs are strings and each has a numeric `legacyId` companion for legacy integrations. Use this for a known custom table ID. For browsing active custom tables, use List Custom Tables (`list-custom-tables`) instead.  OAuth Scopes: employee:custom_fields

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_id = 123; // string | The ID of the custom table to retrieve

try {
    $result = $apiInstance->getCustomTable($custom_table_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->getCustomTable: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_id** | **string**| The ID of the custom table to retrieve | |

### Return type

[**\BhrSdk\Model\CustomFieldDefinitionResponseObject**](../Model/CustomFieldDefinitionResponseObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCustomTables()`

```php
listCustomTables($page, $page_size): \BhrSdk\Model\CustomTablesListResponse
```

List Custom Tables

Returns a paginated list of active custom tables with their fields. IDs are strings and each has a numeric `legacyId` companion for legacy integrations. Use this for browsing active custom tables. For a known custom table ID, use Get Custom Table (`get-custom-table`) instead.  OAuth Scopes: employee:custom_fields

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page = 1; // int | Page number to retrieve. Must be greater than or equal to 1.
$page_size = 100; // int | Maximum number of custom tables to return per page.

try {
    $result = $apiInstance->listCustomTables($page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->listCustomTables: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**| Page number to retrieve. Must be greater than or equal to 1. | [optional] [default to 1] |
| **page_size** | **int**| Maximum number of custom tables to return per page. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\CustomTablesListResponse**](../Model/CustomTablesListResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `reorderPublicCustomTableFields()`

```php
reorderPublicCustomTableFields($custom_table_id, $reorder_custom_table_fields_request): \BhrSdk\Model\CustomTableViewObject
```

Reorder Custom Table Fields

Reorder a custom table's columns. Requires the acting user to be an owner-admin. The `columns` array must include the ID of every field currently in the table; a partial list or an ID that does not belong to this table is rejected with a `422`. Any `id` in the request body is ignored; the table reordered is always the one identified by the path. Returns the full updated custom table, including all fields in their new order. Use this for a lightweight pure-reorder without resending field definitions; to add, remove, or edit fields while also reordering, use Update Custom Table (`update-public-custom-table`) instead.  OAuth Scopes: employee:custom_fields.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_id = 123; // string | The ID of the custom table to reorder fields in.
$reorder_custom_table_fields_request = new \BhrSdk\Model\ReorderCustomTableFieldsRequest(); // \BhrSdk\Model\ReorderCustomTableFieldsRequest

try {
    $result = $apiInstance->reorderPublicCustomTableFields($custom_table_id, $reorder_custom_table_fields_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->reorderPublicCustomTableFields: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_id** | **string**| The ID of the custom table to reorder fields in. | |
| **reorder_custom_table_fields_request** | [**\BhrSdk\Model\ReorderCustomTableFieldsRequest**](../Model/ReorderCustomTableFieldsRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CustomTableViewObject**](../Model/CustomTableViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePublicCustomTable()`

```php
updatePublicCustomTable($custom_table_id, $custom_table_request): \BhrSdk\Model\CustomTableViewObject
```

Update Custom Table

Updates an existing custom table's metadata and, optionally, replaces its full set of columns. Requires the acting user to be an owner-admin. The `tab` value is the target tab's page ID; use Custom Fields > List Custom Fields (`list-custom-fields`) to find the `pageId` of an existing field on the desired tab — changing `tab` moves the table to that page. Any `id` in the request body is ignored; the table edited is always the one identified by the path. Omitted optional fields reset rather than persist: leaving out `allowEdits` resets it to `true`, and leaving out `sortOrderDirection` resets it to `desc`. Omitting `columns` leaves existing columns unchanged; including `columns` replaces the entire column set, deleting any existing column whose `id` is not present in the array — include a column's `id` to update it in place, or omit `id` to add a new column. To add a single column without resending the rest, use Create Custom Table Field (`create-public-custom-table-field`) instead; to delete a single column without resending the rest, use Delete Custom Table Field (`delete-public-custom-table-field`) instead; to reorder columns without resending field definitions, use Reorder Custom Table Fields (`reorder-public-custom-table-fields`) instead. A request that changes nothing returns the table unchanged rather than an error.  OAuth Scopes: employee:custom_fields.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CustomTablesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$custom_table_id = 123; // string | The ID of the custom table to edit.
$custom_table_request = new \BhrSdk\Model\CustomTableRequest(); // \BhrSdk\Model\CustomTableRequest

try {
    $result = $apiInstance->updatePublicCustomTable($custom_table_id, $custom_table_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CustomTablesApi->updatePublicCustomTable: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **custom_table_id** | **string**| The ID of the custom table to edit. | |
| **custom_table_request** | [**\BhrSdk\Model\CustomTableRequest**](../Model/CustomTableRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CustomTableViewObject**](../Model/CustomTableViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
