# # CustomFieldDefinitionResponseObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The string custom field or custom table ID. | [optional]
**legacy_id** | **int** | The legacy numeric custom field or custom table ID. | [optional]
**name** | **string** | The custom field or custom table name. | [optional]
**type** | **string** | The custom field or custom table type. | [optional]
**is_encrypted** | **bool** | Whether the custom field is encrypted. | [optional]
**is_calculated** | **bool** | Whether the custom field is calculated. | [optional]
**is_required** | **bool** | Whether the custom field is required. | [optional]
**order** | **int** | The display order. | [optional]
**page_id** | **string** | The string parent tab/page ID. | [optional]
**page_legacy_id** | **int** | The legacy numeric parent tab/page ID. | [optional]
**section_id** | **string** | The string parent section ID. | [optional]
**section_legacy_id** | **int** | The legacy numeric parent section ID. | [optional]
**custom_table_id** | **string** | The string parent custom table ID when this is a custom table field. | [optional]
**custom_table_legacy_id** | **int** | The legacy numeric parent custom table ID when this is a custom table field. | [optional]
**sort_order_direction** | **string** | The custom table sort order direction. | [optional]
**summarize** | **string** | The custom table field summary setting. | [optional]
**sort_field** | **bool** | Whether this custom table field is the table sort field. | [optional]
**values** | [**\BhrSdk\Model\CustomFieldDefinitionResponseObjectValuesInner[]**](CustomFieldDefinitionResponseObjectValuesInner.md) | List values for list and multilist custom table fields. | [optional]
**fields** | [**\BhrSdk\Model\CustomFieldDefinitionResponseObject[]**](CustomFieldDefinitionResponseObject.md) | Fields on a custom table response. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
