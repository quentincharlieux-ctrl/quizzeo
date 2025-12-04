// Dynamic Quiz Builder (robust with DOMContentLoaded)
document.addEventListener('DOMContentLoaded', () => {
	console.log('JS Chargé !');
	// Global variable
	window.questionCount = 0;

	const container = document.getElementById('questions-container');
	const addQuestionBtn = document.getElementById('btn-add-question');

	function applyTypeVisibility(typeSelect, card){
		const isLibre = typeSelect.value === 'libre';
		const answersContainer = card.querySelector('.answers-container');
		const addChoiceBtn = card.querySelector('.btn-add-choice');
		if (answersContainer) answersContainer.style.display = isLibre ? 'none' : 'block';
		if (addChoiceBtn) addChoiceBtn.style.display = isLibre ? 'none' : 'inline-block';
	}

	function addAnswer(questionIndex, cardEl){
		const choicesContainer = cardEl.querySelector('.answers-container');
		if (!choicesContainer) return;

		const row = document.createElement('div');
		row.className = 'choice-row';

		const input = document.createElement('input');
		input.type = 'text';
		input.name = `questions[${questionIndex}][choices][][text]`;
		input.className = 'form-control';
		input.placeholder = 'Texte du choix';

		const label = document.createElement('label');
		const checkbox = document.createElement('input');
		checkbox.type = 'checkbox';
		checkbox.name = `questions[${questionIndex}][choices][][is_correct]`;
		label.appendChild(checkbox);
		label.appendChild(document.createTextNode(' Bonne réponse'));

		row.appendChild(input);
		row.appendChild(label);
		choicesContainer.appendChild(row);
	}

	function addQuestion(){
		const qIndex = window.questionCount;

		const card = document.createElement('div');
		card.className = 'question-card';

		// Question text
		const textGroup = document.createElement('div');
		textGroup.className = 'form-group';
		const textLabel = document.createElement('label');
		textLabel.textContent = 'Question';
		const textInput = document.createElement('input');
		textInput.type = 'text';
		textInput.name = `questions[${qIndex}][text]`;
		textInput.className = 'form-control';
		textInput.required = true;
		textGroup.appendChild(textLabel);
		textGroup.appendChild(textInput);

		// Type select
		const typeGroup = document.createElement('div');
		typeGroup.className = 'form-group';
		const typeLabel = document.createElement('label');
		typeLabel.textContent = 'Type';
		const typeSelect = document.createElement('select');
		typeSelect.name = `questions[${qIndex}][type]`;
		typeSelect.className = 'form-control';
		typeSelect.appendChild(new Option('QCM', 'qcm'));
		typeSelect.appendChild(new Option('Libre', 'libre'));
		typeGroup.appendChild(typeLabel);
		typeGroup.appendChild(typeSelect);

		// Points input (hidden if libre)
		const pointsGroup = document.createElement('div');
		pointsGroup.className = 'form-group points-group';
		const pointsLabel = document.createElement('label');
		pointsLabel.textContent = 'Points';
		const pointsInput = document.createElement('input');
		pointsInput.type = 'number';
		pointsInput.name = `questions[${qIndex}][points]`;
		pointsInput.className = 'form-control';
		pointsInput.value = '1';
		pointsInput.min = '0';
		pointsInput.step = '1';
		pointsGroup.appendChild(pointsLabel);
		pointsGroup.appendChild(pointsInput);

		// Choices container
		const choicesContainer = document.createElement('div');
		choicesContainer.className = 'answers-container';

		// Actions
		const actions = document.createElement('div');
		actions.className = 'actions';
		const addChoiceBtn = document.createElement('button');
		addChoiceBtn.type = 'button';
		addChoiceBtn.className = 'btn btn-success btn-add-choice';
		addChoiceBtn.textContent = 'Ajouter réponse';
		addChoiceBtn.addEventListener('click', function(){ addAnswer(qIndex, card); });

		actions.appendChild(addChoiceBtn);

		// Assemble
		card.appendChild(textGroup);
		card.appendChild(typeGroup);
		card.appendChild(pointsGroup);
		card.appendChild(choicesContainer);
		card.appendChild(actions);
		container.appendChild(card);

		// Visibility rules
		applyTypeVisibility(typeSelect, card);
		typeSelect.addEventListener('change', function(){ applyTypeVisibility(typeSelect, card); });

		window.questionCount++;
	}

	// Attach listener only if button exists
	if (addQuestionBtn && container){
		addQuestionBtn.addEventListener('click', addQuestion);
	}

	// Expose helpers
	window.quizForm = { addQuestion, addAnswer };
});
