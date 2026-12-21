# # ListFieldOption

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The option ID. | [optional]
**name** | **string** | The display value of the option. In XML format, this is the text content of the &lt;option&gt; element. | [optional]
**archived** | **string** | Whether this option is archived. Archived options are preserved for historical data integrity and continue to appear in responses. Filter by archived: no to show only active options. | [optional]
**created_date** | **string** | The date the option was created, in ISO 8601 format. Server-set on creation; not client-supplied. | [optional]
**archived_date** | **string** | The date the option was archived, in ISO 8601 format. Server-set when archived is first set to yes; persists even if the option is later un-archived. | [optional]
**manageable** | **string** | Whether this individual option can be modified via the API. | [optional]
**frequency** | **string** | The pay frequency for the option. Only present on pay-group list fields. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
