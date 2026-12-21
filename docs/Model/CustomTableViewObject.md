# # CustomTableViewObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The id of the Custom Table | [optional]
**name** | **string** | The name of the Custom Table | [optional]
**type** | **string** | The type of the Custom Table | [optional]
**is_encrypted** | **bool** | Whether the Custom Table is encrypted or not | [optional]
**is_calculated** | **bool** | Whether the Custom Table is calculated or not | [optional]
**is_required** | **bool** | Whether the Custom Table is required or not | [optional]
**order** | **int** | The order of the Custom Table | [optional]
**summarize** | **string** | The aggregation applied when computing totals for this field. Only meaningful for custom table columns; always \&quot;none\&quot; for standalone custom fields and for the custom table object itself. | [optional]
**values** | **string[]** | The values of the Custom Field | [optional]
**fields** | [**\BhrSdk\Model\CustomTableFieldViewObject[]**](CustomTableFieldViewObject.md) | The fields of the Custom Table | [optional]
**sort_order_direction** | **string** | The sort order direction of the Custom Table | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
