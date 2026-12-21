# # WebHookPostFieldDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**alias** | **string** | Field identifier used in the API |
**name** | **string** | Field name |
**type** | **string** | Field type |
**id** | **int** | Field ID. This may be a standard/custom field ID or a synthetic negative ID for calculated fields. |
**page_id** | **int** | ID of the page the field belongs to. Calculated fields may use &#x60;-1&#x60;. Fields without a usable page ID are not available in webhooks. |
**table_id** | **int** | ID of the table the field belongs to |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
