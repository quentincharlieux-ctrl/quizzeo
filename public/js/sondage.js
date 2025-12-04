// Dynamic Sondage Builder (simple: question + choices, no points, no correctness)
document.addEventListener('DOMContentLoaded', () => {
  console.log('Sondage JS Chargé !');
  let questionIndex = 0;

  const container = document.getElementById('sondage-questions-container');
  const addQuestionBtn = document.getElementById('btn-add-sondage-question');

  function addChoice(qIdx, cardEl){
    const choicesContainer = cardEl.querySelector('.answers-container');
    if (!choicesContainer) return;

    const row = document.createElement('div');
    row.className = 'choice-row';

    const input = document.createElement('input');
    input.type = 'text';
    input.name = `questions[${qIdx}][choices][][text]`;
    input.className = 'form-control';
    input.placeholder = 'Texte du choix';

    row.appendChild(input);
    choicesContainer.appendChild(row);
  }

  function addQuestion(){
    const qIdx = questionIndex;

    const card = document.createElement('div');
    card.className = 'question-card';

    // Question text
    const textGroup = document.createElement('div');
    textGroup.className = 'form-group';
    const textLabel = document.createElement('label');
    textLabel.textContent = 'Question';
    const textInput = document.createElement('input');
    textInput.type = 'text';
    textInput.name = `questions[${qIdx}][text]`;
    textInput.className = 'form-control';
    textInput.required = true;
    textGroup.appendChild(textLabel);
    textGroup.appendChild(textInput);

    // Choices container
    const choicesContainer = document.createElement('div');
    choicesContainer.className = 'answers-container';

    // Actions
    const actions = document.createElement('div');
    actions.className = 'actions';
    const addChoiceBtn = document.createElement('button');
    addChoiceBtn.type = 'button';
    addChoiceBtn.className = 'btn btn-success btn-add-choice';
    addChoiceBtn.textContent = 'Ajouter un choix';
    addChoiceBtn.addEventListener('click', function(){ addChoice(qIdx, card); });

    actions.appendChild(addChoiceBtn);

    // Assemble
    card.appendChild(textGroup);
    card.appendChild(choicesContainer);
    card.appendChild(actions);
    container.appendChild(card);

    questionIndex++;
  }

  if (addQuestionBtn && container){
    addQuestionBtn.addEventListener('click', addQuestion);
  }

  window.sondageForm = { addQuestion, addChoice };
});
