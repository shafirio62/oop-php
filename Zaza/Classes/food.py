import random

# Class to design the food
class Food: 
    def __init__(self, WIDTH, HEIGHT, SPACE_SIZE, canvas, Color): 
        # Ensure WIDTH and HEIGHT are large enough for at least one food block
        if WIDTH < SPACE_SIZE or HEIGHT < SPACE_SIZE:
            raise ValueError("Width and Height must be at least as large as SPACE_SIZE")
        
        # Calculate number of possible grid cells horizontally and vertically
        grid_width = WIDTH // SPACE_SIZE
        grid_height = HEIGHT // SPACE_SIZE
        
        # Generate random coordinates within the grid
        x = random.randint(0, grid_width - 1) * SPACE_SIZE
        y = random.randint(0, grid_height - 1) * SPACE_SIZE
        
        # Store coordinates
        self.coordinates = [x, y]
        
        # Draw food on the canvas
        canvas.create_rectangle(x, y, x + SPACE_SIZE, y + SPACE_SIZE, fill=Color, tag="food")