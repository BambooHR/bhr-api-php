# # WebHookPostFieldResponseObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**fields** | [**\BhrSdk\Model\WebHookPostFieldDataObject[]**](WebHookPostFieldDataObject.md) | List of fields that can be included in the webhook payload. Includes standard, custom, table, and calculated fields; some calculated fields use synthetic negative IDs. |
**pages** | [**\BhrSdk\Model\WebHookPostFieldPageDataObject[]**](WebHookPostFieldPageDataObject.md) | Pages referenced by the postable fields in the webhook payload. |
**tables** | [**\BhrSdk\Model\WebHookPostFieldTableDataObject[]**](WebHookPostFieldTableDataObject.md) | Tables referenced by the postable fields in the webhook payload. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
