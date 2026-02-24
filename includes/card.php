<?php
function renderSummaryCard($leftTitle, $leftValue, $leftIcon, $rightTitle, $rightValue, $rightIcon) {
    ?>
    <div class="bg-white rounded-[24px] border border-gray-100 p-6 shadow-sm flex items-center justify-between">
        <div class="flex-1 flex flex-col items-center text-center">
            <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center mb-2 text-orange-400">
                <?php echo $leftIcon; ?>
            </div>
            <h4 class="text-xl font-bold text-gray-800"><?php echo $leftValue; ?></h4>
            <p class="text-[10px] text-gray-400 font-medium"><?php echo $leftTitle; ?></p>
        </div>

        <div class="w-[1px] h-12 bg-gray-100 mx-4"></div>

        <div class="flex-1 flex flex-col items-center text-center">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-2 text-blue-400">
                <?php echo $rightIcon; ?>
            </div>
            <h4 class="text-xl font-bold text-gray-800"><?php echo $rightValue; ?></h4>
            <p class="text-[10px] text-gray-400 font-medium"><?php echo $rightTitle; ?></p>
        </div>
    </div>
    <?php
}
?>