# # CreateLocationRequestAddress

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**address1** | **string** |  | [optional]
**address2** | **string** |  | [optional]
**city** | **string** |  | [optional]
**state_id** | **string** |  | [optional]
**zipcode** | **string** |  | [optional]
**country_id** | **string** |  | [optional]
**timezone** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**remote_location** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
