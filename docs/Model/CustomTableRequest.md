# # CustomTableRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The id of the Custom Table. Ignored on write: the table id always comes from the path (edit) or is assigned by the server (create). | [optional]
**name** | **string** | The name of the Custom Table to be edited / created | [optional]
**type** | **string** | The type of the Custom Table to be edited / created | [optional]
**tab** | [**\BhrSdk\Model\CustomTableRequestTab**](CustomTableRequestTab.md) |  | [optional]
**sort_order_direction** | **string** | The sort order direction of the Custom Table | [optional]
**allow_edits** | **bool** | Whether the Custom Table allows edits or not | [optional]
**columns** | [**\BhrSdk\Model\CustomTableFieldRequest[]**](CustomTableFieldRequest.md) | The columns of the Custom Table to be edited / created | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
