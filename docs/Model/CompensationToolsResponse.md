# # CompensationToolsResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**success** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**tools** | [**\BhrSdk\Model\CompensationToolsDataObject**](CompensationToolsDataObject.md) |  | [optional]
**upsell** | [**\BhrSdk\Model\CompensationUpsellData**](CompensationUpsellData.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
