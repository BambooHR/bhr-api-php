# # ApplicationDetailsQuestionsAndAnswersInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**question** | [**\BhrSdk\Model\ApplicationDetailsQuestionsAndAnswersInnerQuestion**](ApplicationDetailsQuestionsAndAnswersInnerQuestion.md) |  | [optional]
**answer** | [**\BhrSdk\Model\ApplicationDetailsQuestionsAndAnswersInnerAnswer**](ApplicationDetailsQuestionsAndAnswersInnerAnswer.md) |  | [optional]
**has_revisions** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**is_archived** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**archived_date** | **\DateTime** | ISO 8601 datetime when the answer was archived, or null | [optional]
**edited_date** | **\DateTime** | ISO 8601 datetime when the answer was archived, or null | [optional]
**edited_end_date** | **\DateTime** | ISO 8601 datetime when the answer was archived, or null | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
